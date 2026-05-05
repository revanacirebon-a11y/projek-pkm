<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

use Illuminate\Support\Facades\Artisan;

Route::get('/run-migration', function () {
    try {
        Artisan::call('migrate', [
            '--path' => 'database/migrations/2026_05_04_114500_create_sales_table.php',
            '--force' => true
        ]);
        Artisan::call('migrate', [
            '--path' => 'database/migrations/2026_05_04_114501_create_sale_items_table.php',
            '--force' => true
        ]);
        return 'Migrasi berhasil! Silakan refresh halaman sales tadi (http://localhost/tugas%20pkm2/public/sales).';
    } catch (\Exception $e) {
        // Just in case it fails, it will show the error on the screen
        return 'Error saat migrasi: ' . $e->getMessage();
    }
});

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);
});

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\UserController;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('users', UserController::class); // User management route
    
    // Existing protected routes
    Route::resource('items', ItemController::class)->except('show');
    Route::resource('stocks', StockController::class)->only(['index', 'create', 'store']);
    Route::get('reports/stock', [StockReportController::class, 'index'])->name('reports.stock');
});

require __DIR__.'/auth.php';
