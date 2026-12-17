<?php
use App\Http\Controllers\{ClientController, DashboardController, OrderController, ProductController, ProfileController, UserController};
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('clients', ClientController::class)->except('show');
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('orders-export', [OrderController::class, 'export'])->name('orders.export');
    Route::get('orders/{order}/pdf', [OrderController::class, 'pdf'])->name('orders.pdf');
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);

    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'destroy']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
