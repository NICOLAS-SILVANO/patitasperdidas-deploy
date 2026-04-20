<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ComentarioApiController;
use App\Http\Controllers\Api\MapaMascotasController;
use App\Http\Controllers\Api\MascotaApiController;
use Illuminate\Support\Facades\Route;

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
    // Comentarios públicos (solo lectura)
    Route::get('/comentarios', [ComentarioApiController::class, 'index']);

    // === RUTAS DE AUTENTICACIÓN (PÚBLICAS) ===
    Route::prefix('auth')->group(function () {
        Route::post('/registro', [AuthApiController::class, 'register']);
        Route::post('/login', [AuthApiController::class, 'login']);
        Route::post('/recuperar-password', [AuthApiController::class, 'recuperarPassword']);
        Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);
    });

    // === RUTAS DEL MAPA (PÚBLICAS) ===
    Route::prefix('mapa')->group(function () {
        Route::get('/mascotas', [MapaMascotasController::class, 'getMascotasMapa']);
        Route::get('/mascotas/{id}', [MapaMascotasController::class, 'getMascotaDetalle']);
        Route::get('/mascotas/filtros/buscar', [MapaMascotasController::class, 'getMascotasFiltradas']);
    });

    // === RUTAS PÚBLICAS DE MASCOTAS PERDIDAS ===
    Route::get('/mascotas-perdidas', [MascotaApiController::class, 'indexPublico']);
    Route::get('/mascotas-perdidas/{id}', [MascotaApiController::class, 'showPublico']);

    // === RUTAS PÚBLICAS DE MASCOTAS EN ADOPCIÓN ===
    Route::get('/mascotas-en-adopcion', [MascotaApiController::class, 'mascotasEnAdopcionPublico']);
    Route::get('/mascotas-en-adopcion/{id}', [MascotaApiController::class, 'detalleAdopcionPublico']);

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
    Route::get('/comentarios', [ComentarioApiController::class, 'index']);
    Route::post('/comentarios', [ComentarioApiController::class, 'store']);
    Route::put('/comentarios/{id}', [ComentarioApiController::class, 'update']);
    Route::patch('/comentarios/{id}', [ComentarioApiController::class, 'update']);
    Route::delete('/comentarios/{id}', [ComentarioApiController::class, 'destroy']);
    Route::post('/mascotas/{id}/recuperada', [MascotaApiController::class, 'marcarRecuperada']);

        // Dar en adopción
    Route::post('/mascotas/{id}/dar-adopcion', [MascotaApiController::class, 'darAdopcion']);

    // Cancelar adopción
    Route::post('/mascotas/{id}/cancelar-adopcion', [MascotaApiController::class, 'cancelarAdopcion']);

    // Marcar como adoptada
    Route::post('/mascotas/{id}/marcar-adoptada', [MascotaApiController::class, 'marcarAdoptada']);

    // === RUTAS DE AUTENTICACIÓN (PROTEGIDAS) ===
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::get('/perfil', [AuthApiController::class, 'perfil']);
        Route::put('/perfil', [AuthApiController::class, 'actualizarPerfil']);
        Route::post('/cambiar-password', [AuthApiController::class, 'cambiarPassword']);
        Route::post('/foto-perfil', [AuthApiController::class, 'actualizarFotoPerfil']);
        Route::delete('/cuenta', [AuthApiController::class, 'eliminarCuenta']);
    });

    // === RUTAS DE MASCOTAS (PROTEGIDAS) ===
    Route::prefix('mascotas')->group(function () {
        Route::post('/', [MascotaApiController::class, 'store']);
        Route::get('/', [MascotaApiController::class, 'index']);
        Route::get('/{id}', [MascotaApiController::class, 'show']);
        Route::put('/{id}', [MascotaApiController::class, 'update']);
        Route::delete('/{id}', [MascotaApiController::class, 'destroy']);

        // Reportar mascota perdida
        Route::post('/{id}/reportar-perdida', [MascotaApiController::class, 'reportarPerdida']);
        Route::post('/{id}/recuperada', [MascotaApiController::class, 'marcarRecuperada']);

        // Adopción de mascotas
        Route::post('/{id}/dar-adopcion', [MascotaApiController::class, 'darAdopcion']);
        Route::post('/{id}/cancelar-adopcion', [MascotaApiController::class, 'cancelarAdopcion']);
        Route::post('/{id}/marcar-adoptada', [MascotaApiController::class, 'marcarAdoptada']);
    });

    // === RUTAS DE ADOPCIÓN (PROTEGIDAS) ===
    Route::prefix('adopcion')->group(function () {
        Route::get('/mis-mascotas', [MascotaApiController::class, 'misMascotasEnAdopcion']);
    });

    // MIS REPORTES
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