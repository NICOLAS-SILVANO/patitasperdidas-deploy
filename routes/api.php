<?php

use App\Http\Controllers\Api\AvistamientoApiController;
use App\Http\Controllers\Api\ReportePerdidaApiController;
use App\Http\Controllers\Api\MascotaApiController;
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rutas de API para la aplicación móvil de Patitas Perdidas.
| Estas rutas están prefijadas automáticamente con /api
|
*/

// ==================== RUTAS PÚBLICAS (NO requieren autenticación) ====================
Route::prefix('auth')->group(function () {
    // Registro de nuevo usuario
    Route::post('/registro', [AuthApiController::class, 'registro']);

    // Iniciar sesión (login)
    Route::post('/login', [AuthApiController::class, 'login']);

    // Verificar si un token es válido (útil para la app al iniciar)
    Route::get('/verificar', [AuthApiController::class, 'verificarToken']);

    // Solicitar recuperación de contraseña
    Route::post('/recuperar-password', [AuthApiController::class, 'recuperarPassword']);

    // Restablecer contraseña con token
    Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);
});

// ==================== RUTAS PROTEGIDAS (requieren token de autenticación) ====================
Route::middleware('auth:sanctum')->group(function () {

    // ===== RUTAS DE AUTENTICACIÓN (requieren token) =====
    Route::prefix('auth')->group(function () {
        // Cerrar sesión (revocar token)
        Route::post('/logout', [AuthApiController::class, 'logout']);

        // Obtener perfil del usuario autenticado
        Route::get('/perfil', [AuthApiController::class, 'perfil']);

        // Actualizar perfil del usuario
        Route::put('/perfil', [AuthApiController::class, 'actualizarPerfil']);

        // Cambiar contraseña (estando logueado)
        Route::post('/cambiar-password', [AuthApiController::class, 'cambiarPassword']);

        // Actualizar foto de perfil
        Route::post('/foto-perfil', [AuthApiController::class, 'actualizarFotoPerfil']);

        // Eliminar cuenta
        Route::delete('/cuenta', [AuthApiController::class, 'eliminarCuenta']);
    });

    // ===== API DE REPORTES DE MASCOTAS PERDIDAS =====
    Route::prefix('reportes')->group(function () {
        // Obtener TODOS los reportes (activos e inactivos)
        Route::get('/todos', [ReportePerdidaApiController::class, 'todos']);

        // Listar reportes activos con filtros (búsqueda, ubicación, tipo)
        Route::get('/', [ReportePerdidaApiController::class, 'index']);

        // Detalle completo de un reporte específico
        Route::get('/{id}', [ReportePerdidaApiController::class, 'show']);

        // REGISTRAR un nuevo reporte de mascota perdida
        Route::post('/', [ReportePerdidaApiController::class, 'store']);

        // Actualizar un reporte existente
        Route::put('/{id}', [ReportePerdidaApiController::class, 'update']);

        // Eliminar (o desactivar) un reporte
        Route::delete('/{id}', [ReportePerdidaApiController::class, 'destroy']);

        // Reportes cerca de una ubicación
        Route::get('/cerca', [ReportePerdidaApiController::class, 'cercaDe']);

        // Reportes de una mascota específica
        Route::get('/mascota/{mascotaId}', [ReportePerdidaApiController::class, 'porMascota']);

        // MIS REPORTES (del usuario autenticado)
        Route::get('/mis-reportes', [ReportePerdidaApiController::class, 'misReportes']);

        // MARCAR reporte como resuelto
        Route::put('/{id}/resolver', [ReportePerdidaApiController::class, 'resolver']);
    });

    // ===== API DE AVISTAMIENTOS =====
    Route::prefix('avistamientos')->group(function () {
        // Registrar un nuevo avistamiento de mascota perdida
        Route::post('/', [AvistamientoApiController::class, 'store']);

        // Listar avistamientos de un reporte específico
        Route::get('/reporte/{reporteId}', [AvistamientoApiController::class, 'byReporte']);

        // Verificar un avistamiento (admin)
        Route::put('/{id}/verificar', [AvistamientoApiController::class, 'verificar']);

        // MIS AVISTAMIENTOS (del usuario autenticado)
        Route::get('/mis-avistamientos', [AvistamientoApiController::class, 'misAvistamientos']);
    });

    // ===== API DE MASCOTAS =====
    Route::prefix('mascotas')->group(function () {
        // Listar mascotas del usuario autenticado
        Route::get('/', [MascotaApiController::class, 'index']);

        // Registrar nueva mascota
        Route::post('/', [MascotaApiController::class, 'store']);

        // Detalle de una mascota
        Route::get('/{id}', [MascotaApiController::class, 'show']);

        // Actualizar mascota
        Route::put('/{id}', [MascotaApiController::class, 'update']);

        // Eliminar mascota
        Route::delete('/{id}', [MascotaApiController::class, 'destroy']);

        // Subir foto de mascota
        Route::post('/{id}/foto', [MascotaApiController::class, 'subirFoto']);
    });
});


// ==================== RUTAS PÚBLICAS ADICIONALES ====================
// Estadísticas públicas (no requieren autenticación)
/* Route::get('/estadisticas', [EstadisticasApiController::class, 'index']);

// Lista de razas por tipo de mascota
Route::get('/razas/{tipo}', [RazasApiController::class, 'index']); */