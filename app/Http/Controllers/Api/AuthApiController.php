<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Usuario;
use Illuminate\Support\Facades\Schema;

class AuthApiController extends Controller
{
    /**
     * Login vía API
     * Endpoint: POST /api/auth/login
     */
    public function login(Request $request)
    {
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'correo_electronico' => 'required|email',
            'password' => 'required|string',
            'remember' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        // Intentar autenticar
        $credentials = [
            'correo_electronico' => $request->correo_electronico,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials, $request->remember ?? false)) {
            $user = Auth::user();

            // Crear token de acceso para la app móvil
            $token = $user->createToken('auth_token_' . $user->id)->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login exitoso',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'nombres' => $user->nombres,
                    'apellidos' => $user->apellidos,
                    'nombre_completo' => $user->nombres . ' ' . $user->apellidos,
                    'email' => $user->email,
                    'telefono' => $user->telefono,
                    'avatar' => $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : null,
                    'email_verified_at' => $user->email_verified_at,
                ]
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Credenciales incorrectas',
            'errors' => [
                'correo_electronico' => ['Las credenciales proporcionadas no coinciden con nuestros registros.']
            ]
        ], 401);
    }

    /**
     * Registro de nuevo usuario vía API
     * Endpoint: POST /api/auth/register
     */
    public function register(Request $request)
    {
        // Validar los datos de entrada según la vista
        $validator = Validator::make($request->all(), [
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'telefono' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
            'correo_electronico' => 'required|string|email|max:255|unique:usuarios,correo_electronico',
            'contraseña' => 'required|string|min:8|confirmed',
            'contraseña_confirmation' => 'required|string|min:8',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'terminos_aceptados' => 'required|boolean|accepted'
        ], [
            'terminos_aceptados.accepted' => 'Debes aceptar los términos y condiciones para registrarte.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Preparar datos del usuario
            $userData = [
                'nombres' => $request->nombres,
                'apellidos' => $request->apellidos,
                'name' => $request->nombres . ' ' . $request->apellidos,
                'email' => $request->correo_electronico,
                'correo_electronico' => $request->correo_electronico,
                'telefono' => $request->telefono,
                'password' => Hash::make($request->contraseña),
                'contrasena' => Hash::make($request->contraseña),
                'terminos_aceptados' => true,
                'terminos_aceptados_en' => now(),
            ];

            // Manejar la subida de foto de perfil si existe
            if ($request->hasFile('foto_perfil')) {
                $path = $request->file('foto_perfil')->store('fotos_perfil', 'public');
                $userData['foto_perfil'] = $path;
            }

            // Crear el usuario
            $user = Usuario::create($userData);

            // Crear token para el nuevo usuario
            $token = $user->createToken('auth_token_' . $user->id)->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'nombres' => $user->nombres,
                    'apellidos' => $user->apellidos,
                    'nombre_completo' => $user->nombres . ' ' . $user->apellidos,
                    'email' => $user->email,
                    'telefono' => $user->telefono,
                    'avatar' => $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : null,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar usuario: ' . $e->getMessage(),
                'errors' => ['server' => ['Ocurrió un error en el servidor']]
            ], 500);
        }
    }

    /**
     * Login/Registro con Google/Facebook
     * Endpoint: POST /api/auth/social
     */
    public function socialAuth(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'required|in:google,facebook',
            'token' => 'required|string',
            'email' => 'nullable|email',
            'name' => 'nullable|string',
            'provider_id' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Buscar usuario por email o provider_id
            $user = Usuario::where('email', $request->email)
                        ->orWhere(function($query) use ($request) {
                            $query->where('provider', $request->provider)
                                  ->where('provider_id', $request->provider_id);
                        })->first();

            if (!$user) {
                // Crear nuevo usuario
                $nameParts = explode(' ', $request->name ?? 'Usuario');
                $nombres = $nameParts[0] ?? 'Usuario';
                $apellidos = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : 'Social';

                $user = Usuario::create([
                    'nombres' => $nombres,
                    'apellidos' => $apellidos,
                    'name' => $request->name ?? 'Usuario Social',
                    'email' => $request->email,
                    'correo_electronico' => $request->email,
                    'password' => Hash::make(Str::random(16)),
                    'contrasena' => Hash::make(Str::random(16)),
                    'provider' => $request->provider,
                    'provider_id' => $request->provider_id,
                    'terminos_aceptados' => true,
                    'terminos_aceptados_en' => now(),
                    'email_verified_at' => now(),
                ]);
            }

            $token = $user->createToken('auth_token_' . $user->id)->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Autenticación social exitosa',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'nombres' => $user->nombres,
                    'apellidos' => $user->apellidos,
                    'nombre_completo' => $user->nombres . ' ' . $user->apellidos,
                    'email' => $user->email,
                    'telefono' => $user->telefono,
                    'avatar' => $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : null,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en autenticación social: ' . $e->getMessage(),
                'errors' => ['server' => [$e->getMessage()]]
            ], 500);
        }
    }

    /**
     * Obtener usuario autenticado
     * Endpoint: GET /api/user
     */
    public function user(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'nombres' => $user->nombres,
                'apellidos' => $user->apellidos,
                'nombre_completo' => $user->nombres . ' ' . $user->apellidos,
                'email' => $user->email,
                'telefono' => $user->telefono,
                'avatar' => $user->foto_perfil ? asset('storage/' . $user->foto_perfil) : null,
                'email_verified_at' => $user->email_verified_at,
                'terminos_aceptados' => $user->terminos_aceptados,
                'fecha_registro' => $user->created_at,
            ]
        ]);
    }

    /**
     * Cerrar sesión
     * Endpoint: POST /api/logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada exitosamente'
        ]);
    }

    /**
     * Verificar disponibilidad de email
     * Endpoint: POST /api/auth/check-email
     */
    public function checkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $exists = Usuario::where('email', $request->email)
                        ->orWhere('correo_electronico', $request->email)
                        ->exists();

        return response()->json([
            'success' => true,
            'available' => !$exists,
            'message' => $exists ? 'El email ya está registrado' : 'Email disponible'
        ]);
    }
    //perfil
    public function perfil()
    {
    return response()->json([
        'success' => true,
        'data' => auth()->user(),
        'message' => 'Perfil obtenido exitosamente'
    ]);
}
}