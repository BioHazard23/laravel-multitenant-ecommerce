<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Central\AuthController;
use App\Http\Controllers\Central\DashboardController;
use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\Central\CentralAdminController;
use App\Http\Controllers\Central\TenantAdminController;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        // Rutas de autenticación para dominio central
        Route::middleware('guest:central')->group(function () {
            Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Nombre estándar 'login' para redirecciones
            Route::post('/login', [AuthController::class, 'login']);
        });

        // Ruta raíz pública
        Route::get('/', function () {
            return redirect()->route('central.dashboard');
        });

        Route::post('/logout', [AuthController::class, 'logout'])->name('central.logout');

        // Rutas protegidas del dominio central
        Route::middleware('auth:central')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('central.dashboard');

            // CRUD de Tenants
            Route::get('/tenants', [TenantController::class, 'index'])->name('central.tenants.index');
            Route::get('/tenants/create', [TenantController::class, 'create'])->name('central.tenants.create');
            Route::post('/tenants', [TenantController::class, 'store'])->name('central.tenants.store');
            Route::get('/tenants/{tenant}', [TenantController::class, 'show'])->name('central.tenants.show');
            Route::get('/tenants/{tenant}/edit', [TenantController::class, 'edit'])->name('central.tenants.edit');
            Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->name('central.tenants.update');
            Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])->name('central.tenants.destroy');
            Route::post('/tenants/{tenant}/toggle-status', [TenantController::class, 'toggleStatus'])->name('central.tenants.toggle-status');

            // Administradores de Tenant
            Route::get('/tenants/{tenant}/admins', [TenantAdminController::class, 'index'])->name('central.tenants.admins.index');
            Route::get('/tenants/{tenant}/admins/create', [TenantAdminController::class, 'create'])->name('central.tenants.admins.create');
            Route::post('/tenants/{tenant}/admins', [TenantAdminController::class, 'store'])->name('central.tenants.admins.store');
            Route::get('/tenants/{tenant}/admins/{admin}/edit', [TenantAdminController::class, 'edit'])->name('central.tenants.admins.edit');
            Route::put('/tenants/{tenant}/admins/{admin}', [TenantAdminController::class, 'update'])->name('central.tenants.admins.update');
            Route::delete('/tenants/{tenant}/admins/{admin}', [TenantAdminController::class, 'destroy'])->name('central.tenants.admins.destroy');

            // CRUD de Administradores Centrales
            Route::get('/admins', [CentralAdminController::class, 'index'])->name('central.admins.index');
            Route::get('/admins/create', [CentralAdminController::class, 'create'])->name('central.admins.create');
            Route::post('/admins', [CentralAdminController::class, 'store'])->name('central.admins.store');
            Route::get('/admins/{admin}/edit', [CentralAdminController::class, 'edit'])->name('central.admins.edit');
            Route::put('/admins/{admin}', [CentralAdminController::class, 'update'])->name('central.admins.update');
            Route::delete('/admins/{admin}', [CentralAdminController::class, 'destroy'])->name('central.admins.destroy');
        });
    });
}