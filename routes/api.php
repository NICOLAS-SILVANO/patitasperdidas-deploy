<?php

use App\Http\Controllers\Api\MascotaApiController;
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ComentarioApiController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rutas de API para la aplicación móvil de Patitas Perdidas.
|
*/

// ==================== RUTAS PÚBLICAS ====================
Route::prefix('v1')->group(function () {
     //comentarios
    Route::get('/comentarios', [ComentarioApiController::class, 'index']);
    Route::post('/comentarios', [ComentarioApiController::class, 'store'])->middleware('auth:sanctum');


    // === RUTAS DE AUTENTICACIÓN (PÚBLICAS) ===
    Route::prefix('auth')->group(function () {
        Route::post('/registro', [AuthApiController::class, 'register']);
        Route::post('/login', [AuthApiController::class, 'login']);
        Route::post('/recuperar-password', [AuthApiController::class, 'recuperarPassword']);
        Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);
    });

    // === RUTAS PÚBLICAS DE MASCOTAS PERDIDAS ===
    Route::get('/mascotas-perdidas', [MascotaApiController::class, 'indexPublico']);
    Route::get('/mascotas-perdidas/{id}', [MascotaApiController::class, 'showPublico']);

    // === RUTAS DE REPORTES (PÚBLICAS) ===
    Route::prefix('reportes')->group(function () {
        Route::get('/', [MascotaApiController::class, 'indexPublico']);
        Route::get('/recientes', [MascotaApiController::class, 'indexPublico']);
        Route::get('/destacados', [MascotaApiController::class, 'indexPublico']);
        Route::get('/especie/{especie}', [MascotaApiController::class, 'indexPublico']);
        Route::get('/cercanos', [MascotaApiController::class, 'indexPublico']);
        Route::get('/buscar', [MascotaApiController::class, 'indexPublico']);
        Route::get('/{id}', [MascotaApiController::class, 'showPublico']);
    });

    // ESTADÍSTICAS PÚBLICAS
    Route::get('/estadisticas', [MascotaApiController::class, 'indexPublico']);
});

// ==================== RUTAS PROTEGIDAS ====================
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // === RUTAS DE COMENTARIOS (PROTEGIDAS) ===
    // Solo usuarios autenticados pueden crear, editar y eliminar
     Route::get('/comentarios', [ComentarioApiController::class, 'index']);
    Route::post('/comentarios', [ComentarioApiController::class, 'store']);
    Route::put('/comentarios/{id}', [ComentarioApiController::class, 'update']);
    Route::patch('/comentarios/{id}', [ComentarioApiController::class, 'update']);
    Route::delete('/comentarios/{id}', [ComentarioApiController::class, 'destroy']);

    // === RUTAS DE AUTENTICACIÓN (PROTEGIDAS) ===
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::get('/perfil', [AuthApiController::class, 'perfil']);
        Route::put('/perfil', [AuthApiController::class, 'actualizarPerfil']);
        Route::post('/cambiar-password', [AuthApiController::class, 'cambiarPassword']);
        Route::post('/foto-perfil', [AuthApiController::class, 'actualizarFotoPerfil']);
        Route::delete('/cuenta', [AuthApiController::class, 'eliminarCuenta']);
        //Route::get('/perfil', [AuthApiController::class, 'me']);

        Route::post('/comentarios', [ComentarioApiController::class, 'store']);
        Route::put('/comentarios/{id}', [ComentarioApiController::class, 'update']);
        Route::patch('/comentarios/{id}', [ComentarioApiController::class, 'update']);
        Route::delete('/comentarios/{id}', [ComentarioApiController::class, 'destroy']);
    });

    // === RUTAS DE MASCOTAS (PROTEGIDAS) ===
    Route::prefix('mascotas')->group(function () {
        Route::post('/', [MascotaApiController::class, 'store']);
        Route::get('/', [MascotaApiController::class, 'index']);
        Route::get('/{id}', [MascotaApiController::class, 'show']);
        Route::put('/{id}', [MascotaApiController::class, 'update']);
        Route::delete('/{id}', [MascotaApiController::class, 'destroy']);
        Route::post('/{id}/reportar-perdida', [MascotaApiController::class, 'reportarPerdida']);
        Route::post('/{id}/recuperada', [MascotaApiController::class, 'marcarRecuperada']);
    });

    // MIS REPORTES (del usuario)
    Route::get('/mis-reportes', [MascotaApiController::class, 'index']);
});

// Ruta de prueba
Route::get('/v1/health', function() {
    return response()->json([
        'status' => 'OK',
        'message' => 'API Patitas Perdidas funcionando correctamente',
        'version' => '1.0.0',
        'timestamp' => now()
    ]);
});