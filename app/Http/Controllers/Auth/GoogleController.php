<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AuthProvider;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Mail\BienvenidaMail;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Paso 1: Redirección.
     * Envía al usuario a la página de inicio de sesión de Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Paso 2: Callback (Respuesta).
     * Recibe los datos que Google envía de vuelta tras el inicio de sesión.
     *
     * Estrategia:
     *  1. Busca por id_google (ya vinculado previamente).
     *  2. Si no, busca por correo (usuario local existente → vincula la cuenta).
     *  3. Si no existe, crea el usuario con todos los campos requeridos.
     */
    public function handleGoogleCallback()
    {
        try {
            $userGoogle = Socialite::driver('google')->stateless()->user();

            Log::info('Google OAuth callback', [
                'email' => $userGoogle->email,
                'name' => $userGoogle->name,
                'id' => $userGoogle->id,
            ]);

            // 1. Buscar por id_google
            $usuario = Usuario::where('id_google', $userGoogle->id)->first();

            if (! $usuario) {
                // 2. Buscar por correo
                $usuario = Usuario::where('correo_electronico', $userGoogle->email)->first();

                if ($usuario) {
                    // Cuenta encontrada: vincular Google y reactivar si fue suspensión voluntaria
                    if ($usuario->estado === UserStatus::Suspendido && $usuario->suspendido_por === $usuario->id) {
                        $usuario->reactivar();
                    }
                    $usuario->update([
                        'id_google' => $userGoogle->id,
                        'proveedor' => AuthProvider::Google,
                        'proveedor_id' => $userGoogle->id,
                        'proveedor_token' => $userGoogle->token,
                        'avatar_url' => $usuario->avatar_url ?? $userGoogle->avatar,
                        'correo_verificado' => true,
                    ]);
                } else {
                    // 3. Nuevo usuario — crear con todos los campos requeridos
                    $usuario = Usuario::create([
                        'correo_electronico' => $userGoogle->email,
                        'nombres' => $userGoogle->name,
                        'apellidos' => '',
                        'proveedor' => AuthProvider::Google,
                        'proveedor_id' => $userGoogle->id,
                        'id_google' => $userGoogle->id,
                        'proveedor_token' => $userGoogle->token,
                        'avatar_url' => $userGoogle->avatar,
                        'correo_verificado' => true,
                        'estado' => UserStatus::Activo,
                        'rol' => UserRole::UsuarioBase,
                        'terminos_aceptados' => true,
                        'terminos_aceptados_en' => now(),
                    ]);
                    Mail::to($usuario->correo_electronico)->send(new BienvenidaMail($usuario));
                }
            } else {
                // Usuario ya vinculado: actualizar token; reactivar si estaba suspendido por sí mismo
                if ($usuario->estado === UserStatus::Suspendido && $usuario->suspendido_por === $usuario->id) {
                    $usuario->reactivar();
                }
                $usuario->update([
                    'proveedor_token' => $userGoogle->token,
                    'avatar_url' => $userGoogle->avatar ?? $usuario->avatar_url,
                ]);
            }

            Log::info('User resolved', ['user_id' => $usuario->id]);

            // Bloquear acceso si fue suspendido por un admin
            if ($usuario->estado === UserStatus::Suspendido && $usuario->suspendido_por !== $usuario->id) {
                return redirect()->route('login')
                    ->with('error', 'Tu cuenta ha sido suspendida. Contacta al soporte para más información.');
            }

            Auth::login($usuario, true);
            $usuario->update(['ultimo_acceso' => now()]);
            request()->session()->regenerate();

            return redirect()->route('inicio');
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            return redirect('/auth/google')
                ->with('error', 'Hubo un problema con la autenticación. Por favor, intenta de nuevo.');
        } catch (\Exception $e) {
            Log::error('Error en Google OAuth', ['error' => $e->getMessage()]);

            return redirect('/login')
                ->with('error', 'Error al autenticar con Google: '.$e->getMessage());
        }
    }
}
