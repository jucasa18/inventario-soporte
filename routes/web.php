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
use App\Http\Controllers\ConsumableController;
use App\Http\Controllers\ConsumableMovementController;
use App\Http\Controllers\ConsumableCategoryController;
use App\Models\Consumable;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentCategoryController;
use App\Http\Controllers\EquipmentImportController;
use App\Http\Controllers\EmployeeImportController;
use App\Http\Controllers\EquipmentAssignmentController;
use App\Http\Controllers\EquipmentAssignmentImportController;
use App\Http\Controllers\EquipmentReturnController;
use App\Http\Controllers\EmployeeEquipmentController;
use App\Http\Controllers\MaintenanceController;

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
// Panel del administrador.
Route::get('/dashboard', function () {

    // Consumibles activos registrados.
    $totalConsumables = Consumable::where('is_active', true)
        ->count();

    // Consumibles que necesitan reabastecimiento.
    $lowStockCount = Consumable::where('is_active', true)
        ->whereColumn('stock', '<=', 'minimum_stock')
        ->count();

    // Listado de consumibles que necesitan compra.
    $lowStockConsumables = Consumable::with('category')
        ->where('is_active', true)
        ->whereColumn('stock', '<=', 'minimum_stock')
        ->orderBy('stock')
        ->get();

    return view('dashboard', compact(
        'totalConsumables',
        'lowStockCount',
        'lowStockConsumables'
    ));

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


    // Importación masiva de empleados.
    Route::middleware(['auth', 'role:administrador'])->group(function () {

        Route::get('employees/import', [EmployeeImportController::class, 'create'])
            ->name('employees.import.create');

        Route::post('employees/import', [EmployeeImportController::class, 'store'])
            ->name('employees.import.store');

    });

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

    // Consulta y movimientos de consumibles.
    Route::middleware([
        'auth',
        'role:administrador,supervisor,tecnico-soporte'
    ])->group(function () {

        // Listado de consumibles.
        Route::get('/consumables', [ConsumableController::class, 'index'])
            ->name('consumables.index');

        // Historial de movimientos.
        Route::get('/consumables/{consumable}/movements', [ConsumableMovementController::class, 'index'])
            ->name('consumables.movements.index');

        // Formulario para registrar movimientos.
        Route::get('/consumables/{consumable}/movements/create', [ConsumableMovementController::class, 'create'])
            ->name('consumables.movements.create');

        // Guardar movimientos.
        Route::post('/consumables/{consumable}/movements', [ConsumableMovementController::class, 'store'])
            ->name('consumables.movements.store');
    });

// Administración de consumibles.
Route::middleware([
    'auth',
    'role:administrador,supervisor'
])->group(function () {

    Route::get('/consumables/create', [ConsumableController::class, 'create'])
        ->name('consumables.create');

    Route::post('/consumables', [ConsumableController::class, 'store'])
        ->name('consumables.store');

    Route::get('/consumables/{consumable}/edit', [ConsumableController::class, 'edit'])
        ->name('consumables.edit');

    Route::put('/consumables/{consumable}', [ConsumableController::class, 'update'])
        ->name('consumables.update');

    Route::delete('/consumables/{consumable}', [ConsumableController::class, 'destroy'])
        ->name('consumables.destroy');

   Route::resource('consumable-categories', ConsumableCategoryController::class)
    ->except(['show'])
    ->middleware(['auth', 'role:administrador,supervisor']);
});

    // Importación masiva de equipos.
    Route::get('equipment/import', [EquipmentImportController::class, 'create'])
        ->name('equipment.import.create');

    Route::post('equipment/import', [EquipmentImportController::class, 'store'])
        ->name('equipment.import.store');

    // Inventario de equipos.
    Route::middleware(['auth', 'role:administrador,supervisor,tecnico-soporte'])->group(function () {
        Route::resource('equipment', EquipmentController::class);
    });

    // Administración de categorías de equipos.
    Route::middleware(['auth', 'role:administrador,supervisor'])->group(function () {
        Route::resource('equipment-categories', EquipmentCategoryController::class)
            ->except(['show', 'destroy']);

        Route::patch(
            '/equipment-categories/{equipmentCategory}/toggle-status',
            [EquipmentCategoryController::class, 'toggleStatus']
        )->name('equipment-categories.toggle-status');
    });


// Administración de asignaciones de equipos.
Route::middleware(['auth', 'role:administrador,supervisor'])
    ->group(function () {

        Route::get('equipment-assignments', [EquipmentAssignmentController::class, 'index'])
            ->name('equipment-assignments.index');

        Route::get('equipment-assignments/create', [EquipmentAssignmentController::class, 'create'])
            ->name('equipment-assignments.create');

        Route::post('equipment-assignments', [EquipmentAssignmentController::class, 'store'])
            ->name('equipment-assignments.store');

            // Importación masiva de asignaciones.
            Route::get('equipment-assignments/import', [EquipmentAssignmentImportController::class, 'create'])
                ->name('equipment-assignments.import.create');

            Route::post('equipment-assignments/import', [EquipmentAssignmentImportController::class, 'store'])
                ->name('equipment-assignments.import.store');

        Route::get('equipment-assignments/{equipmentAssignment}', [EquipmentAssignmentController::class, 'show'])
            ->name('equipment-assignments.show');

            // Devolución de equipos.
            Route::get('equipment-assignments/{equipmentAssignment}/return', [EquipmentReturnController::class, 'create'])
                ->name('equipment-assignments.return.create');

            Route::post('equipment-assignments/{equipmentAssignment}/return', [EquipmentReturnController::class, 'store'])
                ->name('equipment-assignments.return.store');

                Route::get('equipment-assignments/{equipmentAssignment}/pdf', [EquipmentAssignmentController::class, 'pdf'])
                 ->name('equipment-assignments.pdf');

    });

    // Inventario personal del empleado.
Route::middleware(['auth', 'role:empleado'])
    ->group(function () {

        Route::get('empleado/equipos', [EmployeeEquipmentController::class, 'index'])
            ->name('empleado.equipment.index');

        Route::get('empleado/equipos/{equipmentAssignment}/pdf', [EmployeeEquipmentController::class, 'pdf'])
            ->name('empleado.equipment.pdf');

    });

    // Mantenimiento de equipos.
Route::middleware([
    'auth',
    'role:administrador,supervisor,tecnico-soporte'
])->group(function () {

    Route::get('maintenance', [MaintenanceController::class, 'index'])
        ->name('maintenance.index');

    Route::get('maintenance/create', [MaintenanceController::class, 'create'])
        ->middleware('role:administrador,supervisor')
        ->name('maintenance.create');

    Route::post('maintenance', [MaintenanceController::class, 'store'])
        ->middleware('role:administrador,supervisor')
        ->name('maintenance.store');

    Route::get('maintenance/{maintenance}', [MaintenanceController::class, 'show'])
        ->name('maintenance.show');

    Route::post('maintenance/{maintenance}/start', [MaintenanceController::class, 'start'])
        ->name('maintenance.start');

    Route::get('maintenance/{maintenance}/complete', [MaintenanceController::class, 'completeForm'])
        ->name('maintenance.complete.create');

    Route::post('maintenance/{maintenance}/complete', [MaintenanceController::class, 'complete'])
        ->name('maintenance.complete.store');

    Route::post('maintenance/{maintenance}/cancel', [MaintenanceController::class, 'cancel'])
        ->middleware('role:administrador,supervisor')
        ->name('maintenance.cancel');

});


/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});