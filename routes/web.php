<?php

use App\Http\Controllers\Auth\FacebookController;
//usando el controlador de google proporcionado por laravel socialite
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// despues de el metodo de autenticacion a vista de prueba home
Route::get('/home', function () {
    return view('home');
})->middleware('auth')->name('home');

// Google Authentication socialite
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Facebook Authentication
Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);

// Ruta para la Política de Privacidad
//Route::get('/privacy', function () {
    //return '<h1>Política de Privacidad de PatitasPerdidas</h1><p>Tus datos están seguros y solo se usan para autenticación.</p>';
//});

// Ruta para la Eliminación de Datos
//Route::get('/delete-user', function () {
    //return '<h1>Eliminación de Datos</h1><p>Para borrar tus datos, envía un correo a ing.developer.patitas@gmail.com</p>';
//});
