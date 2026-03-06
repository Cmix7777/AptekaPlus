<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminProductController;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Каталог и товары
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/product/{product}', [CatalogController::class, 'show'])->name('products.show');

// Авторизация (только для гостей)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Выход
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Маршруты для авторизованных пользователей
Route::middleware(['auth'])->group(function () {
    // Профиль
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    
    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
});

// Админ-панель
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::post('/products/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::post('/products/{product}/delete', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
});