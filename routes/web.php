<?php

use App\Http\Controllers\Auth\FacebookController;
// usando el controlador de google proporcionado por laravel socialite
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PerfilControlador;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('inicio');

Auth::routes();

// despues de el metodo de autenticacion a vista de prueba home
Route::get('/inicio', function () {
    return view('home');
})->middleware('auth')->name('inicio');

// Google Authentication socialite
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.iniciar-sesion');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Facebook Authentication
Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('facebook.iniciar-sesion');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);

// Rutas de Perfil (protegidas)
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [PerfilControlador::class, 'ver'])->name('perfil.ver');
    Route::get('/perfil/editar', [PerfilControlador::class, 'editar'])->name('perfil.editar');
    Route::put('/perfil', [PerfilControlador::class, 'actualizar'])->name('perfil.actualizar');
    Route::post('/perfil/suspender', [PerfilControlador::class, 'suspender'])->name('perfil.suspender');
});

// Rutas Legales (públicas)
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/terminos-condiciones', [LegalController::class, 'terminos'])->name('terminos');
    Route::get('/privacidad', [LegalController::class, 'privacidad'])->name('privacidad');
    Route::get('/cookies', [LegalController::class, 'cookies'])->name('cookies');
    Route::get('/aviso-legal', [LegalController::class, 'avisoLegal'])->name('aviso-legal');
});
