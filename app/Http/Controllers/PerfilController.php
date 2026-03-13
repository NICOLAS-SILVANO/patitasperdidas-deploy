<?php

namespace App\Http\Controllers;

use App\Enums\AuthProvider;
use App\Mail\CuentaEliminadaMail;
use App\Mail\CuentaSuspendidaMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PerfilController extends Controller
{
    /**
     * Mostrar el perfil del usuario autenticado.
     */
    public function ver()
    {
        $usuario = Auth::user();

        return view('perfil.ver', compact('usuario'));
    }

    /**
     * Mostrar formulario de edición de perfil.
     */
    public function editar()
    {
        $usuario = Auth::user();

        return view('perfil.editar', compact('usuario'));
    }

    /**
     * Actualizar información del perfil.
     */
    public function actualizar(Request $request)
    {
        $usuario = Auth::user();
        $esOAuth = $usuario->proveedor->esOAuth();

        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'nullable|string|max:100',
            'correo_electronico' => $esOAuth
                ? 'required|email|max:255'
                : 'required|email|max:255|unique:usuarios,correo_electronico,'.$usuario->id,
            'telefono' => 'nullable|string|regex:/^[0-9]{10,15}$/',
            'biografia' => 'nullable|string|max:500',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'contrasena_actual' => 'nullable|string',
            'nueva_contrasena' => 'nullable|string|min:8|confirmed',
            'nueva_contrasena_confirmation' => 'nullable|string',
        ], [
            'telefono.regex' => 'El teléfono debe contener solo números (10 a 15 dígitos).',
        ]);

        // Actualizar datos básicos
        $usuario->nombres = $validated['nombres'];
        $usuario->apellidos = $validated['apellidos'] ?? '';
        $usuario->telefono = $validated['telefono'] ?? null;
        $usuario->biografia = $validated['biografia'] ?? null;

        // En cuentas OAuth, el correo vinculado se conserva.
        if (! $esOAuth) {
            $usuario->correo_electronico = $validated['correo_electronico'];
        }

        // Cambio de contraseña (solo para usuarios locales)
        if (! empty($validated['nueva_contrasena'])) {
            if ($usuario->proveedor->value !== 'local') {
                return back()->withErrors(['nueva_contrasena' => 'Los usuarios con OAuth no pueden cambiar la contraseña desde aquí.']);
            }
            if (! Hash::check($request->input('contrasena_actual', ''), $usuario->contrasena)) {
                return back()->withErrors(['contrasena_actual' => 'La contraseña actual es incorrecta.']);
            }
            $usuario->contrasena = $validated['nueva_contrasena'];
        }

        // Manejar subida de foto de perfil
        if ($request->hasFile('foto_perfil')) {
            if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }

            $imagen = $request->file('foto_perfil');
            $nombreArchivo = 'perfil_'.$usuario->id.'_'.time().'.'.$imagen->getClientOriginalExtension();

            $manager = new ImageManager(new Driver);
            $imagenProcesada = $manager->read($imagen->getPathname())
                ->cover(400, 400)
                ->encode();

            $ruta = 'perfiles/'.$nombreArchivo;
            Storage::disk('public')->put($ruta, (string) $imagenProcesada);

            $usuario->foto_perfil = $ruta;
        }

        $usuario->save();

        return redirect()->route('perfil.ver')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    /**
     * Suspender temporalmente la cuenta del usuario (auto-suspensión).
     * suspendido_por = propio ID del usuario → distingue de suspensión por admin.
     */
    public function suspender(Request $request)
    {
        $usuario = Auth::user();

        $validated = $request->validate([
            'razon' => 'nullable|string|max:500',
        ]);

        // Pasar el propio ID para saber que fue auto-suspensión
        $usuario->suspender($validated['razon'] ?? null, $usuario->id);

        // Notificar por correo antes de cerrar sesión
        Mail::to($usuario->correo_electronico)
            ->send(new CuentaSuspendidaMail($usuario, $validated['razon'] ?? null, porAdmin: false));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Tu cuenta ha sido suspendida temporalmente.');
    }

    /**
     * Eliminar definitivamente la cuenta del usuario.
     * - Usuarios locales: requiere contraseña + escribir "ELIMINAR"
     * - Usuarios OAuth (Google/Facebook): solo requiere escribir "ELIMINAR"
     */
    public function eliminarDefinitivamente(Request $request)
    {
        $usuario = Auth::user();
        $esOAuth = $usuario->proveedor->esOAuth();

        // Validación condicional según tipo de cuenta
        $rules = ['confirmacion' => 'required|in:ELIMINAR'];
        if (! $esOAuth) {
            $rules['password'] = 'required|string';
        }
        $validated = $request->validate($rules, [
            'confirmacion.in' => 'Debes escribir exactamente ELIMINAR para confirmar.',
        ]);

        // Solo verificar contraseña en cuentas locales
        if (! $esOAuth && ! Hash::check($validated['password'], $usuario->contrasena)) {
            return back()->withErrors(['password' => 'La contraseña es incorrecta.']);
        }

        // Eliminar foto de perfil si existe
        if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
            Storage::disk('public')->delete($usuario->foto_perfil);
        }

        // Capturar datos antes del soft delete para el correo
        $correo = $usuario->correo_electronico;
        $snapshot = clone $usuario;
        $token = $usuario->proveedor_token;
        $proveedor = $usuario->proveedor;

        // Anonimizar email e IDs OAuth ANTES del soft-delete
        // Esto permite que el mismo correo/cuenta OAuth se registre de nuevo como cuenta nueva
        $usuario->forceFill([
            'correo_electronico' => 'eliminado_'.$usuario->id.'@eliminado.local',
            'id_google' => null,
            'id_facebook' => null,
            'proveedor_id' => null,
        ])->saveQuietly();

        // Soft delete con estado y eliminado_por = propio ID (auto-eliminación)
        $usuario->marcarEliminada($usuario->id);

        // Revocar token OAuth si aplica (buena práctica / GDPR)
        if ($token) {
            try {
                if ($proveedor === AuthProvider::Google) {
                    // Google: POST al endpoint de revocación
                    Http::asForm()->post(
                        'https://oauth2.googleapis.com/revoke',
                        ['token' => $token]
                    );
                } elseif ($proveedor === AuthProvider::Facebook) {
                    // Facebook: DELETE /me/permissions revoca los permisos
                    Http::delete(
                        'https://graph.facebook.com/me/permissions',
                        ['access_token' => $token]
                    );
                }
            } catch (\Exception) {
                // No bloquear el flujo si el revoke falla
            }
        }

        // Notificar por correo
        Mail::to($correo)->send(new CuentaEliminadaMail($snapshot, porAdmin: false));

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Tu cuenta ha sido eliminada permanentemente.');
    }

    /**
     * Reactivar cuenta suspendida.
     * Solo para admin o si el usuario contacta soporte.
     */
    public function reactivar(Request $request, $id)
    {
        // Este método lo usaría un admin
        $usuario = \App\Models\Usuario::findOrFail($id);
        $usuario->reactivar();

        return redirect()->back()->with('success', 'Cuenta reactivada correctamente.');
    }
}
