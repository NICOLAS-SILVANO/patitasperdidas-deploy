<?php

use App\Http\Controllers\AdopcionesController;
// usando el controlador de google proporcionado por laravel socialite
use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ComentarioController; // 👈 AGREGAR ESTO
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PerfilComercialController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

// Rutas de autenticación con prevención de caché
Auth::routes();

// despues de el metodo de autenticacion a vista de prueba home
Route::get('/inicio', function () {
    return view('home');
})->middleware('auth')->name('inicio');

// =============================================
// RUTAS DE COMENTARIOS (agregadas)
// =============================================
Route::middleware(['auth', 'prevent.back'])->group(function () {
    Route::get('/comentarios', [ComentarioController::class, 'index'])->name('comentarios.index');
    Route::post('/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
    Route::delete('/comentarios/{id}', [ComentarioController::class, 'destroy'])->name('comentarios.destroy');
    // Dentro del grupo de rutas protegidas
    Route::get('/comentarios/{id}/editar', [ComentarioController::class, 'edit'])->name('comentarios.edit');
    Route::put('/comentarios/{id}', [ComentarioController::class, 'update'])->name('comentarios.update');

});

// 🆕 RUTAS PÚBLICAS DEL MAPA DE MASCOTAS PERDIDAS
// =============================================
// Mapa de mascotas perdidas (PÚBLICO - sin autenticación)
Route::get('/mascotas/mapa-reportes', [MascotaController::class, 'mapaReportes'])
    ->name('mascotas.mapa-reportes');
Route::get('/mascotas/{id}/vista-rapida', [MascotaController::class, 'vistaRapida'])->name('mascotas.vista-rapida');
// Detalles públicos de una mascota perdida (PÚBLICO - sin autenticación)
Route::get('/mascotas/{mascota}/detalles-publicos', [MascotaController::class, 'detallesPublicos'])
    ->name('mascotas.detalles-publicos');
// Rutas Públicas de Reportes (visible para todos)
Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
Route::get('/reportes/{reporte}', [ReporteController::class, 'show'])->name('reportes.show');
Route::get('/mascotas/{mascota}/dar-adopcion', [MascotaController::class, 'darAdopcion'])
    ->name('mascotas.dar-adopcion');
Route::get('/adopciones', [AdopcionesController::class, 'index'])
    ->name('adopciones.index');
// Formulario para dar en adopción
Route::get('/adopciones/{mascota}/dar', [AdopcionesController::class, 'darAdopcion'])
    ->name('adopciones.dar');
// Guardar adopción
Route::post('/adopciones/{mascota}', [AdopcionesController::class, 'guardarAdopcion'])
    ->name('adopciones.guardar');
// Eliminar adopción
Route::delete('/adopciones/{mascota}', [AdopcionesController::class, 'eliminarAdopcion'])
    ->name('adopciones.eliminar');

// Google Authentication socialite
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.iniciar-sesion');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Facebook Authentication
Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('facebook.iniciar-sesion');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);

// Rutas de Perfil (protegidas, con prevención de caché)
Route::middleware(['auth', 'prevent.back'])->group(function () {
    Route::get('/perfil', [PerfilController::class, 'ver'])->name('perfil.ver');
    Route::get('/perfil/editar', [PerfilController::class, 'editar'])->name('perfil.editar');
    Route::put('/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::post('/perfil/suspender', [PerfilController::class, 'suspender'])->name('perfil.suspender');
    Route::delete('/perfil/eliminar', [PerfilController::class, 'eliminarDefinitivamente'])->name('perfil.eliminar');

    // Rutas de Perfil Comercial (solicitud - para usuarios sin perfil comercial)
    Route::get('/unirse-como-socio', [PerfilComercialController::class, 'index'])->name('comercial.index');
    Route::post('/unirse-como-socio', [PerfilComercialController::class, 'guardar'])->name('comercial.guardar');
    Route::post('/comercial/obtener-ubicacion', [PerfilComercialController::class, 'obtenerUbicacion'])->name('comercial.obtener-ubicacion');
    Route::get('/unirse-como-socio/{perfil}/pago', [PerfilComercialController::class, 'mostrarPago'])->name('comercial.pago');
    Route::post('/unirse-como-socio/{perfil}/pago', [PerfilComercialController::class, 'procesarPago'])->name('comercial.procesar-pago');
    Route::get('/unirse-como-socio/esperando', [PerfilComercialController::class, 'esperando'])->name('comercial.esperando');

    // Dashboard y gestión del socio comercial (solo socios aprobados)
    Route::middleware('es.comercial')->group(function () {
        Route::get('/mi-negocio', [PerfilComercialController::class, 'dashboard'])->name('comercial.dashboard');
        Route::get('/mi-negocio/editar', [PerfilComercialController::class, 'editar'])->name('comercial.editar');
        Route::put('/mi-negocio', [PerfilComercialController::class, 'actualizar'])->name('comercial.actualizar');
    });

    // Panel de administración (SuperAdmin + Admin con permisos diferenciados)
    Route::middleware('es.admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/solicitud/{perfil}', [SuperAdminController::class, 'verSolicitud'])->name('solicitud.detalle');

        // Acciones exclusivas de SuperAdmin
        Route::middleware('es.super.admin')->group(function () {
            Route::post('/perfil/{perfil}/aprobar', [SuperAdminController::class, 'aprobar'])->name('aprobar');
            Route::post('/perfil/{perfil}/rechazar', [SuperAdminController::class, 'rechazar'])->name('rechazar');
            Route::post('/perfil/{perfil}/suspender', [SuperAdminController::class, 'suspender'])->name('suspender');
            Route::post('/perfil/{perfil}/activar', [SuperAdminController::class, 'activar'])->name('activar');
            Route::delete('/perfil/{perfil}/eliminar', [SuperAdminController::class, 'eliminar'])->name('eliminar');
        });
    });

    // Rutas de Mascotas
    Route::resource('mascotas', MascotaController::class);

    // Rutas de Mascotas
    Route::resource('mascotas', MascotaController::class);

    // Agrega estas líneas para adopciones

    // Ruta para reportar mascota como perdida (GET=formulario, POST=procesar)
    Route::get('/mascotas/{mascota}/reportar-perdida', [MascotaController::class, 'formularioReportePerdida'])
        ->name('mascotas.reportar-perdida');
    Route::post('/mascotas/{mascota}/reportar-perdida', [MascotaController::class, 'procesarReportePerdida'])
        ->name('mascotas.procesar-reporte');

    // Ruta para marcar como recuperada
    Route::post('/mascotas/{mascota}/marcar-recuperada', [MascotaController::class, 'marcarRecuperada'])
        ->name('mascotas.marcar-recuperada');
    Route::post('/mascotas/{mascota}/adopcion', [AdopcionesController::class, 'guardarAdopcion'])
        ->name('mascotas.guardar-adopcion');
});

// Rutas Legales (públicas)
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/terminos-condiciones', [LegalController::class, 'terminos'])->name('terminos');
    Route::get('/privacidad', [LegalController::class, 'privacidad'])->name('privacidad');
    Route::get('/cookies', [LegalController::class, 'cookies'])->name('cookies');
    Route::get('/aviso-legal', [LegalController::class, 'avisoLegal'])->name('aviso-legal');
});
