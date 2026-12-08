<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('shop.catalog');
Route::get('/catalogo/{product}', [CatalogController::class, 'show'])->name('shop.products.show');
Route::get('/promociones', [CatalogController::class, 'promotions'])->name('shop.promotions');
Route::get('/nosotros', [HomeController::class, 'about'])->name('shop.about');
Route::get('/contacto', [HomeController::class, 'contact'])->name('shop.contact');

Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrito/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/carrito', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/pedidos', [CartController::class, 'checkout'])->name('shop.orders.store');
Route::get('/pedidos/{sale}', [CartController::class, 'receipt'])->name('shop.orders.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('productos', ProductController::class)
            ->parameters(['productos' => 'product'])
            ->names('products');

        Route::resource('categorias', CategoryController::class)
            ->parameters(['categorias' => 'category'])
            ->names('categories');

        Route::resource('clientes', CustomerController::class)
            ->parameters(['clientes' => 'customer'])
            ->names('customers');

        Route::get('/inventario', [ProductController::class, 'inventory'])->name('inventory.index');
        Route::patch('/inventario/{product}', [ProductController::class, 'updateStock'])->name('inventory.update');

        Route::resource('ventas', SaleController::class)
            ->parameters(['ventas' => 'sale'])
            ->names('sales')
            ->only(['index', 'create', 'store', 'show']);
        Route::post('/ventas/{sale}/confirmar', [SaleController::class, 'confirm'])->name('sales.confirm');
        Route::post('/ventas/{sale}/entregar', [SaleController::class, 'deliver'])->name('sales.deliver');
        Route::post('/ventas/{sale}/cancelar', [SaleController::class, 'cancel'])->name('sales.cancel');
    });
