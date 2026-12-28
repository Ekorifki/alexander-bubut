<?php

use App\Application\Controllers\AuthController;
use App\Application\Controllers\NotaController;
use App\Application\Controllers\ProgresController;
use App\Application\Controllers\TrackingController;
use App\Application\Controllers\WorkOrderController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::view('/', 'landing.index')->name('landing');
Route::get('/tracking', [TrackingController::class, 'show'])->name('tracking.show');
Route::post('/tracking/{token}/upload-proof', [TrackingController::class, 'uploadProof'])->name('tracking.upload-proof');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Routes (RBAC: admin only)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [WorkOrderController::class, 'dashboardAdmin'])->name('dashboard');
    Route::get('/progres', [ProgresController::class, 'adminIndex'])->name('progres.index');
    Route::post('/progres/{id}/end', [ProgresController::class, 'endProgress'])->name('progres.end');

    Route::get('/nota', [NotaController::class, 'index'])->name('nota.index');
    Route::get('/nota/create', [NotaController::class, 'create'])->name('nota.create');
    Route::post('/nota', [NotaController::class, 'store'])->name('nota.store');
    Route::get('/nota/{id}', [NotaController::class, 'show'])->name('nota.show');
    Route::get('/nota/{id}/edit', [NotaController::class, 'edit'])->name('nota.edit');
    Route::put('/nota/{id}', [NotaController::class, 'update'])->name('nota.update');
    Route::post('/nota/{id}/validate', [NotaController::class, 'validatePayment'])->name('nota.validate');
});

// Marketing Routes (RBAC: marketing only)
Route::middleware(['auth', 'role:marketing'])->prefix('marketing')->name('marketing.')->group(function () {
    Route::get('/dashboard', [WorkOrderController::class, 'dashboardMarketing'])->name('dashboard');
});

// Produksi Routes (RBAC: produksi only)
Route::middleware(['auth', 'role:produksi'])->prefix('produksi')->name('produksi.')->group(function () {
    Route::get('/dashboard', [WorkOrderController::class, 'dashboardProduksi'])->name('dashboard');
    Route::get('/work-order/{id}', [ProgresController::class, 'produksiShow'])->name('work-order.show');
    Route::post('/work-order/{id}', [ProgresController::class, 'produksiStore'])->name('work-order.store');
});

// Shared Work Order CRUD Routes (RBAC: admin & marketing)
Route::middleware(['auth', 'role:admin,marketing'])->prefix('work-order')->name('work-orders.')->group(function () {
    Route::get('/create', [WorkOrderController::class, 'create'])->name('create');
    Route::post('/', [WorkOrderController::class, 'store'])->name('store');
    Route::get('/{id}', [WorkOrderController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [WorkOrderController::class, 'edit'])->name('edit');
    Route::put('/{id}', [WorkOrderController::class, 'update'])->name('update');
    Route::delete('/{id}', [WorkOrderController::class, 'destroy'])->name('destroy');
});
