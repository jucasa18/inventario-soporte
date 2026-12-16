<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketEmailLogController;
use App\Http\Controllers\TicketAttachmentController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\SessionController;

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

// Panel del administrador.
Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'role:administrador'])
    ->name('dashboard');

// Panel del supervisor.
Route::get('/supervisor/dashboard', function () {
    return view('supervisor.dashboard');
})
    ->middleware(['auth', 'role:supervisor'])
    ->name('supervisor.dashboard');

// Panel del técnico.
Route::get('/tecnico/dashboard', function () {
    return view('tecnico.dashboard');
})
    ->middleware(['auth', 'role:tecnico-soporte'])
    ->name('tecnico.dashboard');

// Panel del empleado.
Route::get('/empleado/dashboard', function () {
    return view('empleado.dashboard');
})
    ->middleware(['auth', 'role:empleado'])
    ->name('empleado.dashboard');

/*
|--------------------------------------------------------------------------
| Módulo de empleados
|--------------------------------------------------------------------------
*/

Route::resource('employees', EmployeeController::class)
    ->middleware(['auth', 'role:administrador,supervisor']);




Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [PasswordResetController::class, 'reset'])
    ->name('password.store');

Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->name('password.email');

/*
|--------------------------------------------------------------------------
| Módulo de usuarios
|--------------------------------------------------------------------------
*/

Route::resource('users', UserController::class)
    ->only(['index', 'edit', 'update'])
    ->middleware(['auth', 'role:administrador']);

/*
|--------------------------------------------------------------------------
| Módulo de tickets
|--------------------------------------------------------------------------
*/

// Listado y registro de tickets.
// Los cuatro roles pueden consultar y registrar solicitudes.
// Las reglas de acceso se validarán también en el controlador.
Route::middleware('auth')->group(function () {

    // Listado de tickets.
    Route::get('/tickets', [TicketController::class, 'index'])
        ->name('tickets.index');

    // Formulario para registrar tickets.
    Route::get('/tickets/create', [TicketController::class, 'create'])
        ->name('tickets.create');

    // Guardar un nuevo ticket.
    Route::post('/tickets', [TicketController::class, 'store'])
        ->name('tickets.store');

    // Consultar el detalle de un ticket.
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
        ->name('tickets.show');
        // Asignar un ticket a un técnico.
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])
        ->name('tickets.assign');
    // Cambiar el estatus de un ticket.
    Route::post('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
        ->name('tickets.status');    
    Route::post('/tickets/{ticket}/confirm', [TicketController::class, 'confirmByEmployee'])
        ->name('tickets.confirm');
    Route::post('/tickets/{ticket}/reject-confirmation', [TicketController::class, 'rejectByEmployee'])
        ->name('tickets.reject-confirmation');    
        // Cancelar un ticket propio del empleado.
    Route::post('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])
        ->name('tickets.cancel');
            // Historial de notificaciones por correo.
    Route::get('/email-history', [TicketEmailLogController::class, 'index'])
        ->middleware('role:administrador')
        ->name('emails.history');
    Route::get('/tickets/{ticket}/pdf', [TicketController::class, 'pdf'])
    ->name('tickets.pdf');   
    Route::get(
    '/tickets/{ticket}/attachments/{filename}',
    [TicketAttachmentController::class, 'download']
    )->name('tickets.attachments.download');
    

});

    // Administración de sesiones activas
    Route::middleware(['auth', 'role:administrador'])->group(function () {

    Route::get('/sessions', [SessionController::class, 'index'])
        ->name('sessions.index');

    Route::delete('/sessions/{sessionId}', [SessionController::class, 'destroy'])
        ->name('sessions.destroy');

});


/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});