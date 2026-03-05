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

class FacebookController extends Controller
{
    /**
     * Redirecciona a Facebook para que inicie la autenticación.
     */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    /**
     * Recibe los datos de Facebook tras el inicio de sesión.
     *
     * Estrategia:
     *  1. Busca por id_facebook (ya vinculado previamente).
     *  2. Si no, busca por correo (usuario local existente → vincula la cuenta).
     *  3. Si no existe, crea el usuario con todos los campos requeridos.
     */
    public function handleFacebookCallback()
    {
        try {
            $userFacebook = Socialite::driver('facebook')->stateless()->user();

            Log::info('Facebook OAuth callback', [
                'email' => $userFacebook->email,
                'name' => $userFacebook->name,
                'id' => $userFacebook->id,
            ]);

            // 1. Buscar por id_facebook
            $usuario = Usuario::where('id_facebook', $userFacebook->id)->first();

            if (! $usuario) {
                // 2. Buscar por correo
                $usuario = Usuario::where('correo_electronico', $userFacebook->email)->first();

                if ($usuario) {
                    // Cuenta encontrada: vincular Facebook y reactivar si fue suspensión voluntaria
                    if ($usuario->estado === UserStatus::Suspendido && $usuario->suspendido_por === $usuario->id) {
                        $usuario->reactivar();
                    }
                    $usuario->update([
                        'id_facebook' => $userFacebook->id,
                        'proveedor' => AuthProvider::Facebook,
                        'proveedor_id' => $userFacebook->id,
                        'proveedor_token' => $userFacebook->token,
                        'avatar_url' => $usuario->avatar_url ?? $userFacebook->avatar,
                        'correo_verificado' => true,
                    ]);
                } else {
                    // 3. Nuevo usuario — crear con todos los campos requeridos
                    $usuario = Usuario::create([
                        'correo_electronico' => $userFacebook->email,
                        'nombres' => $userFacebook->name,
                        'apellidos' => '',
                        'proveedor' => AuthProvider::Facebook,
                        'proveedor_id' => $userFacebook->id,
                        'id_facebook' => $userFacebook->id,
                        'proveedor_token' => $userFacebook->token,
                        'avatar_url' => $userFacebook->avatar ?? null,
                        'correo_verificado' => true,
                        'estado' => UserStatus::Activo,
                        'rol' => UserRole::UsuarioBase,
                        'terminos_aceptados' => true,
                        'terminos_aceptados_en' => now(),
                    ]);
                    Mail::to($usuario->correo_electronico)->send(new BienvenidaMail($usuario));
                }
            } else {
                // Usuario ya vinculado: actualizar token; reactivar solo si fue suspensión voluntaria
                if ($usuario->estado === UserStatus::Suspendido && $usuario->suspendido_por === $usuario->id) {
                    $usuario->reactivar();
                }
                $usuario->update([
                    'proveedor_token' => $userFacebook->token,
                    'avatar_url' => $userFacebook->avatar ?? $usuario->avatar_url,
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
            return redirect('/auth/facebook')
                ->with('error', 'Hubo un problema con la autenticación. Por favor, intenta de nuevo.');
        } catch (\Exception $e) {
            Log::error('Error en Facebook OAuth', ['error' => $e->getMessage()]);

            return redirect('/login')
                ->with('error', 'Error al autenticar con Facebook: '.$e->getMessage());
        }
    }
}
