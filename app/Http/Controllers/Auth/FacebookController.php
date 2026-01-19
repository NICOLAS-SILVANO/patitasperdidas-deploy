<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class FacebookController extends Controller
{
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $userFacebook = Socialite::driver('facebook')->stateless()->user();

            Log::info('Facebook OAuth callback', [
                'email' => $userFacebook->email,
                'name' => $userFacebook->name,
                'id' => $userFacebook->id,
            ]);

            try {
                $user = User::updateOrCreate([
                    'correo_electronico' => $userFacebook->email,
                ], [
                    'nombres' => $userFacebook->name,
                    'id_facebook' => $userFacebook->id,
                    'avatar_url' => $userFacebook->avatar ?? null,
                ]);

                Log::info('User created/updated', ['user_id' => $user->id_usuario]);
            } catch (\Exception $e) {
                Log::error('Error creating user', ['error' => $e->getMessage()]);
                throw $e;
            }

            try {
                Auth::login($user, true);
                Log::info('Auth::login called', ['authenticated' => Auth::check()]);
            } catch (\Exception $e) {
                Log::error('Error in Auth::login', ['error' => $e->getMessage()]);
                throw $e;
            }

            try {
                request()->session()->regenerate();
                Log::info('Session regenerated');
            } catch (\Exception $e) {
                Log::error('Error regenerating session', ['error' => $e->getMessage()]);
                throw $e;
            }

            Log::info('Redirecting to home', ['user_id' => $user->id_usuario, 'authenticated' => Auth::check()]);

            return redirect()->route('home');
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            return redirect('/auth/facebook')
                ->with('error', 'Hubo un problema con la autenticación. Por favor, intenta de nuevo.');
        } catch (\Exception $e) {
            return redirect('/login')
                ->with('error', 'Error al autenticar con Facebook: '.$e->getMessage());
        }
    }
}
