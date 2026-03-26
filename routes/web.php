<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public routes for clause 4
Route::get('/public/qr/{radio_id}', [PublicController::class, 'showQrForm'])->name('public.qr');
Route::post('/public/qr/{radio_id}', [PublicController::class, 'submitQrForm']);
Route::get('/public/history', [PublicController::class, 'history'])->name('public.history');

// Authenticated routes shared by all roles
Route::middleware(['auth'])->group(function () {

    // Dashboard (role-aware)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile / Configuracion (all roles)
    Route::get('/configuracion', [ProfileController::class, 'show'])->name('profile.settings');
    Route::post('/configuracion/datos', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/configuracion/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Admin routes
    Route::prefix('admin')->group(function () {
        Route::get('/inventory', [AdminController::class, 'inventory'])->name('admin.inventory');
        Route::get('/inventory/create', [AdminController::class, 'createRadio'])->name('admin.inventory.create');
        Route::post('/inventory', [AdminController::class, 'storeRadio'])->name('admin.inventory.store');
        Route::get('/inventory/{id}/documents', [AdminController::class, 'showRadioDocuments'])->name('admin.inventory.documents');
        Route::post('/inventory/import', [AdminController::class, 'import'])->name('admin.import');
        Route::get('/inventory/export', [AdminController::class, 'export'])->name('admin.export');
        
        // Operaciones Masivas Admin
        Route::get('/massive/ingreso', [\App\Http\Controllers\MassiveTransactionController::class, 'showIngresoMasivo'])->name('admin.massive.ingreso');
        Route::post('/massive/ingreso', [\App\Http\Controllers\MassiveTransactionController::class, 'processIngresoMasivo'])->name('admin.massive.ingreso.store');

        // CRUD Usuarios y Áreas
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names('admin.users');
        
        // Export/Import Áreas
        Route::post('areas/import', [\App\Http\Controllers\Admin\AreaController::class, 'import'])->name('admin.areas.import');
        Route::get('areas/export', [\App\Http\Controllers\Admin\AreaController::class, 'export'])->name('admin.areas.export');
        
        Route::resource('areas', \App\Http\Controllers\Admin\AreaController::class)->names('admin.areas');
    });

    // Operator routes
    Route::prefix('operator')->group(function () {
        Route::get('/dashboard', [OperatorController::class, 'dashboard'])->name('operator.dashboard');
        Route::post('/loan/search', [OperatorController::class, 'search'])->name('operator.search');
        Route::post('/user/search-dni', [OperatorController::class, 'getUserByDni'])->name('operator.user.search');
        Route::get('/loan/create/{radio_id}', [OperatorController::class, 'createLoan'])->name('operator.loan.create');
        Route::post('/loan/store', [OperatorController::class, 'storeLoan'])->name('operator.loan.store');

        Route::get('/acta/{movimiento_id}', [OperatorController::class, 'downloadActa'])->name('operator.acta.download');
        Route::get('/guia/{movimiento_id}', [OperatorController::class, 'downloadGuia'])->name('operator.guia.download');

        // Operaciones Masivas Operador
        Route::get('/massive/prestamo', [\App\Http\Controllers\MassiveTransactionController::class, 'showPrestamoMasivo'])->name('operator.massive.prestamo');
        Route::post('/massive/prestamo', [\App\Http\Controllers\MassiveTransactionController::class, 'processPrestamoMasivo'])->name('operator.massive.prestamo.store');
        Route::post('/massive/regularize/{transaccion}', [\App\Http\Controllers\MassiveTransactionController::class, 'regularizeGuia'])->name('operator.massive.regularize');
        Route::get('/massive/acta/{transaccion}', [\App\Http\Controllers\MassiveTransactionController::class, 'downloadActaMasiva'])->name('operator.massive.acta.download');

        Route::get('/loan/{radio_id}/documents', [OperatorController::class, 'manageDocuments'])->name('operator.loan.documents');
        Route::post('/loan/{radio_id}/documents', [OperatorController::class, 'uploadDocument'])->name('operator.loan.documents.store');
    });

    // User routes (Regular Users)
    Route::prefix('user')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
    });
});
