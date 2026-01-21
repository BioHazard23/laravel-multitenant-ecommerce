<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use App\Http\Controllers\Tenant\PublicController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\AuthController;
use App\Http\Controllers\Tenant\DashboardController;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    // Rutas públicas (catálogo)
    Route::get('/', [PublicController::class, 'index'])->name('tenant.home');
    Route::get('/producto/{product}', [PublicController::class, 'show'])->name('tenant.product.show');

    // Rutas de autenticación del tenant
    Route::middleware('guest')->group(function () {
        Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('tenant.login');
        Route::post('/admin/login', [AuthController::class, 'login']);
    });

    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('tenant.logout');

    // Panel de administración del tenant (protegido)
    Route::middleware('auth')->prefix('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('tenant.dashboard');

        // CRUD de Productos
        Route::get('/productos', [ProductController::class, 'index'])->name('tenant.products.index');
        Route::get('/productos/crear', [ProductController::class, 'create'])->name('tenant.products.create');
        Route::post('/productos', [ProductController::class, 'store'])->name('tenant.products.store');
        Route::get('/productos/{product}/editar', [ProductController::class, 'edit'])->name('tenant.products.edit');
        Route::put('/productos/{product}', [ProductController::class, 'update'])->name('tenant.products.update');
        Route::delete('/productos/{product}', [ProductController::class, 'destroy'])->name('tenant.products.destroy');
    });
});
