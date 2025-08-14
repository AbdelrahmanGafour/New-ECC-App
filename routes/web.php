<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginControler;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ShowProduct;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\Admin\ProductController as adminProductController;
Route::get('/', [HomeController::class, 'index']);

Route::get('/products', [ProductsController::class, 'index'])->middleware('check.name')->name('Products.index');
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/send-message', [ContactController::class, 'sendMessage']);
Route::get('/products/{id}', [ShowProduct::class, 'index'])->name('product.id');
Route::prefix('auth')->group(function () {
    Route::get('/register', [RegisterController::class, 'index'])->name('auth.register');
    Route::get('/login', [LoginControler::class, 'index'])->name('auth.login');
    Route::post('/submit-login', [LoginControler::class, 'LoginSubmite'])->name('Submit.login');
    Route::post('/logout', [LoginControler::class, 'logout'])->name('Submit.logout');
    Route::post('/create-user', [RegisterController::class, 'Create'])->name('auth.create.user');
});
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('admin-product', adminProductController::class);
    
});