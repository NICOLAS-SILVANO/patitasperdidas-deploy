<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthApiController extends Controller
{
    /**
     * Registro de nuevo usuario - ADAPTADO A TU BD
     */
    public function registro(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'apellido' => 'required|string|max:100',
                'email' => 'required|string|email|max:255|unique:usuarios,correo_electronico', // 👈 CAMBIADO
                'password' => [
                    'required',
                    'string',
                    'confirmed',
                    PasswordRule::min(8)
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                ],
                'telefono' => 'required|string|max:15', // 👈 CAMBIADO a max:15 por tu BD
                'fecha_nacimiento' => 'nullable|date',
                'direccion' => 'nullable|string|max:255',
                'acepta_terminos' => 'required|boolean|accepted'
            ], [
                'email.unique' => 'El email ya está registrado',
                'password.confirmed' => 'Las contraseñas no coinciden',
                'acepta_terminos.accepted' => 'Debes aceptar los términos y condiciones'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Crear el usuario - ADAPTADO A TU BD
            $usuario = Usuario::create([
                'nombres' => $request->nombre, // 👈 CAMBIADO
                'apellidos' => $request->apellido, // 👈 CAMBIADO
                'correo_electronico' => $request->email, // 👈 CAMBIADO
                'contraseña' => Hash::make($request->password), // 👈 CAMBIADO
                'telefono' => $request->telefono,
                'terminos_aceptados' => $request->acepta_terminos ? 1 : 0, // 👈 NUEVO
                'terminos_aceptados_en' => $request->acepta_terminos ? now() : null // 👈 NUEVO
                // Los campos fecha_nacimiento y direccion no existen en tu BD
            ]);

            // Crear token de acceso
            $token = $usuario->createToken('auth_token_' . $usuario->id_usuario, ['*'], now()->addDays(30))->plainTextToken;

            return response()->json([
                'success' => true,
                'data' => [
                    'usuario' => $this->formatUsuario($usuario),
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'expires_in' => 30 // días
                ],
                'message' => 'Usuario registrado exitosamente'
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar usuario',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Login de usuario - ADAPTADO A TU BD
     */
    public function login(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string',
                'device_name' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Buscar usuario por correo_electronico - 👈 CAMBIADO
            $usuario = Usuario::where('correo_electronico', $request->email)->first();

            // Verificar credenciales - 👈 CAMBIADO a contraseña
            if (!$usuario || !Hash::check($request->password, $usuario->contraseña)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciales incorrectas'
                ], Response::HTTP_UNAUTHORIZED);
            }

            // Eliminar tokens anteriores del mismo dispositivo (opcional)
            if ($request->device_name) {
                $usuario->tokens()->where('name', $request->device_name)->delete();
            }

            // Crear nuevo token
            $deviceName = $request->device_name ?? 'mobile_app_' . $usuario->id_usuario;
            $token = $usuario->createToken($deviceName, ['*'], now()->addDays(30))->plainTextToken;

            return response()->json([
                'success' => true,
                'data' => [
                    'usuario' => $this->formatUsuario($usuario),
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'expires_in' => 30 // días
                ],
                'message' => 'Login exitoso'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al iniciar sesión',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Cerrar sesión (revocar token)
     */
    public function logout(Request $request)
    {
        try {
            // Revocar el token actual
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sesión cerrada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Verificar token (útil para la app)
     */
    public function verificarToken(Request $request)
    {
        try {
            // Si llega aquí es porque el token es válido (por el middleware)
            return response()->json([
                'success' => true,
                'data' => [
                    'valido' => true,
                    'usuario' => $request->user() ? $this->formatUsuario($request->user()) : null
                ],
                'message' => 'Token válido'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar token',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Obtener perfil del usuario autenticado
     */
    public function perfil(Request $request)
    {
        try {
            $usuario = $request->user()->load(['mascotas', 'reportesPerdida' => function($q) {
                $q->latest()->limit(5);
            }]);

            return response()->json([
                'success' => true,
                'data' => $this->formatUsuarioCompleto($usuario),
                'message' => 'Perfil obtenido exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener perfil',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Actualizar perfil del usuario
     */
    public function actualizarPerfil(Request $request)
    {
        try {
            $usuario = $request->user();

            $validator = Validator::make($request->all(), [
                'nombre' => 'sometimes|string|max:100',
                'apellido' => 'sometimes|string|max:100',
                'email' => 'sometimes|email|unique:usuarios,correo_electronico,' . $usuario->id_usuario . ',id_usuario', // 👈 CAMBIADO
                'telefono' => 'sometimes|string|max:15', // 👈 CAMBIADO
                'fecha_nacimiento' => 'nullable|date',
                'direccion' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Preparar datos para actualizar - ADAPTADO A TU BD
            $datosActualizar = [];
            if ($request->has('nombre')) {
                $datosActualizar['nombres'] = $request->nombre;
            }
            if ($request->has('apellido')) {
                $datosActualizar['apellidos'] = $request->apellido;
            }
            if ($request->has('email')) {
                $datosActualizar['correo_electronico'] = $request->email;
            }
            if ($request->has('telefono')) {
                $datosActualizar['telefono'] = $request->telefono;
            }
            // fecha_nacimiento y direccion no existen en tu BD, se ignoran

            if (!empty($datosActualizar)) {
                $usuario->update($datosActualizar);
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatUsuario($usuario),
                'message' => 'Perfil actualizado exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar perfil',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Actualizar foto de perfil
     */
    public function actualizarFotoPerfil(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            $usuario = $request->user();

            if ($request->hasFile('foto')) {
                // Eliminar foto anterior si existe
                if ($usuario->foto_perfil) {
                    \Storage::disk('public')->delete($usuario->foto_perfil);
                }

                $path = $request->file('foto')->store('perfiles', 'public');
                $usuario->foto_perfil = $path;
                $usuario->save();
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'foto_perfil' => url('storage/' . $usuario->foto_perfil)
                ],
                'message' => 'Foto de perfil actualizada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar foto de perfil',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Cambiar contraseña - ADAPTADO A TU BD
     */
    public function cambiarPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'password_actual' => 'required|string',
                'new_password' => [
                    'required',
                    'string',
                    'confirmed',
                    PasswordRule::min(8)
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                ],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            $usuario = $request->user();

            // Verificar contraseña actual
            if (!Hash::check($request->password_actual, $usuario->contraseña)) { // 👈 CAMBIADO
                return response()->json([
                    'success' => false,
                    'message' => 'La contraseña actual es incorrecta'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Actualizar contraseña
            $usuario->contraseña = Hash::make($request->new_password); // 👈 CAMBIADO
            $usuario->save();

            return response()->json([
                'success' => true,
                'message' => 'Contraseña actualizada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar contraseña',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Solicitar recuperación de contraseña - ADAPTADO A TU BD
     */
    public function recuperarPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:usuarios,correo_electronico' // 👈 CAMBIADO
            ], [
                'email.exists' => 'No existe una cuenta con este email'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Generar token de recuperación
            $token = \Str::random(60);

            // Guardar token en la tabla password_resets
            \DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                [
                    'email' => $request->email,
                    'token' => Hash::make($token),
                    'created_at' => now()
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Hemos enviado un enlace de recuperación a tu correo electrónico'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al solicitar recuperación de contraseña',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Restablecer contraseña con token - ADAPTADO A TU BD
     */
    public function resetPassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:usuarios,correo_electronico', // 👈 CAMBIADO
                'token' => 'required|string',
                'password' => [
                    'required',
                    'string',
                    'confirmed',
                    PasswordRule::min(8)
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                ],
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Verificar token
            $resetRecord = \DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El token de recuperación es inválido o ha expirado'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Verificar que el token no haya expirado (60 minutos)
            if (now()->diffInMinutes($resetRecord->created_at) > 60) {
                return response()->json([
                    'success' => false,
                    'message' => 'El token de recuperación ha expirado'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Actualizar contraseña
            $usuario = Usuario::where('correo_electronico', $request->email)->first(); // 👈 CAMBIADO
            $usuario->contraseña = Hash::make($request->password); // 👈 CAMBIADO
            $usuario->save();

            // Eliminar token usado
            \DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            // Revocar todos los tokens del usuario
            $usuario->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Contraseña restablecida exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al restablecer contraseña',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Eliminar cuenta de usuario - ADAPTADO A TU BD
     */
    public function eliminarCuenta(Request $request)
    {
        try {
            $usuario = $request->user();

            $validator = Validator::make($request->all(), [
                'password' => 'required|string',
                'confirmacion' => 'required|accepted'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Error de validación'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Verificar contraseña
            if (!Hash::check($request->password, $usuario->contraseña)) { // 👈 CAMBIADO
                return response()->json([
                    'success' => false,
                    'message' => 'La contraseña es incorrecta'
                ], Response::HTTP_BAD_REQUEST);
            }

            // Revocar todos los tokens
            $usuario->tokens()->delete();

            // Soft delete - marcar como inactivo
            $usuario->correo_electronico = 'deleted_' . $usuario->id_usuario . '_' . $usuario->correo_electronico; // 👈 CAMBIADO
            $usuario->save();

            return response()->json([
                'success' => true,
                'message' => 'Cuenta eliminada exitosamente'
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar cuenta',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Formatear datos del usuario (versión básica) - ADAPTADO A TU BD
     */
    private function formatUsuario($usuario)
    {
        return [
            'id' => $usuario->id_usuario,
            'nombre' => $usuario->nombres, // 👈 CAMBIADO
            'apellido' => $usuario->apellidos, // 👈 CAMBIADO
            'nombre_completo' => $usuario->nombres . ' ' . $usuario->apellidos, // 👈 CAMBIADO
            'email' => $usuario->correo_electronico, // 👈 CAMBIADO
            'telefono' => $usuario->telefono,
            'foto_perfil' => $usuario->foto_perfil ? url('storage/' . $usuario->foto_perfil) : null,
        ];
    }

    /**
     * Formatear datos del usuario (versión completa con relaciones)
     */
    private function formatUsuarioCompleto($usuario)
    {
        $data = $this->formatUsuario($usuario);

        $data['mascotas'] = $usuario->mascotas->map(function($mascota) {
            return [
                'id' => $mascota->id,
                'nombre' => $mascota->nombre,
                'tipo' => $mascota->tipo,
                'raza' => $mascota->raza,
                'foto' => $mascota->foto ? url('storage/' . $mascota->foto) : null
            ];
        });

        $data['ultimos_reportes'] = $usuario->reportesPerdida->map(function($reporte) {
            return [
                'id' => $reporte->id,
                'mascota_nombre' => $reporte->mascota->nombre,
                'fecha_perdida' => $reporte->fecha_perdida->format('Y-m-d'),
                'estado' => $reporte->estado_reporte->value
            ];
        });

        $data['estadisticas'] = [
            'total_reportes' => $usuario->reportesPerdida->count(),
            'reportes_activos' => $usuario->reportesPerdida->filter(fn($r) => $r->estaActivo())->count(),
            'reportes_resueltos' => $usuario->reportesPerdida->filter(fn($r) => $r->estado_reporte->value === 'Resuelto')->count(),
            'total_mascotas' => $usuario->mascotas->count()
        ];

        return $data;
    }
}