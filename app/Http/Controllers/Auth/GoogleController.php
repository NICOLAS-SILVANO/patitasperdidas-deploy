<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $userGoogle = Socialite::driver('google')->stateless()->user();
            
            $user = User::updateOrCreate([
                'email' => $userGoogle->email,
            ], [
                'name' => $userGoogle->name,
                'google_id' => $userGoogle->id,
                'avatar' => $userGoogle->avatar,
            ]);

            Auth::login($user);

            return redirect()->intended('/home');
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            return redirect('/auth/google')
                ->with('error', 'Hubo un problema con la autenticación. Por favor, intenta de nuevo.');
        } catch (\Exception $e) {
            return redirect('/login')
                ->with('error', 'Error al autenticar con Google: ' . $e->getMessage());
        }
    }
    
}