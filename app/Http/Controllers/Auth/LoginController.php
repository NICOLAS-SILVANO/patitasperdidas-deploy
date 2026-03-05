<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/inicio';

    /**
     * Vista a mostrar para el login.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.iniciar-sesion');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Use the correo_electronico column for authentication instead of the default email column.
     */
    protected function username(): string
    {
        return 'correo_electronico';
    }

    /**
     * The user has been authenticated.
     * - Si se suspendió a sí mismo: se reactiva automáticamente al volver a ingresar.
     * - Si fue suspendido por un admin: se bloquea el acceso hasta que el admin la reactive.
     * - Actualiza ultimo_acceso.
     *
     * @param  mixed  $user
     * @return \Illuminate\Http\RedirectResponse|null
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->estado === UserStatus::Suspendido) {
            // Auto-reactivar si fue suspensión voluntaria del propio usuario
            if ($user->suspendido_por === $user->id) {
                $user->reactivar();
            } else {
                // Suspendido por admin — bloquear acceso
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['correo_electronico' => 'Tu cuenta ha sido suspendida. Contacta al soporte para más información.']);
            }
        }

        $user->update(['ultimo_acceso' => now()]);

        return null;
    }
}
