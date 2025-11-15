<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UomController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });





// LOGIN PAGE
Route::get('/', [App\Http\Controllers\LoginController::class, 'showLogin'])->name('login');
Route::post('/', [App\Http\Controllers\LoginController::class, 'login'])->name('login.submit');

// LOGOUT
Route::get('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

// Protect halaman produk
Route::middleware(['checklogin'])->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/{id}/update', [ProductController::class, 'update'])->name('products.update');
    Route::get('/products/{id}/delete', [ProductController::class, 'destroy'])->name('products.delete');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::get('/users/{id}/delete', [UserController::class, 'destroy'])->name('users.delete');
    Route::get('/users/{id}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

    Route::get('/uom', [UomController::class, 'index'])->name('uom.index');
    Route::get('/uom/create', [UomController::class, 'create'])->name('uom.create');
    Route::post('/uom/store', [UomController::class, 'store'])->name('uom.store');
    Route::get('/uom/{id}/edit', [UomController::class, 'edit'])->name('uom.edit');
    Route::post('/uom/{id}/update', [UomController::class, 'update'])->name('uom.update');
    Route::get('/uom/{id}/delete', [UomController::class, 'destroy'])->name('uom.delete');

});