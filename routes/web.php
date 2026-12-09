<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

// Mostrar formulario de inicio de sesión.
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

// Procesar inicio de sesión.
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest')
    ->name('login.process');

/*
|--------------------------------------------------------------------------
| Rutas protegidas
|--------------------------------------------------------------------------
*/

// Cerrar sesión.
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel principal.
Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware('auth')
    ->name('dashboard');

// Redireccionar la página principal.
Route::get('/', function () {
    return redirect()->route('dashboard');
});