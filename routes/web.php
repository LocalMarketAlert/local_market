<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['guest'])->group(function(){

    Route::get('/signup',[AuthController::class,'register'])->name('signup');
    Route::post('/save-user',[AuthController::class,'save'])->name('addUSER');
    
    
    Route::get('/login',[AuthController::class,'login'])->name('login');
    Route::post('/login_user',[AuthController::class,'login_user'])->name('login.user');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/dashboard',function (){
 return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/products', [ProductController::class, 'index'])->middleware('auth')->name('products');
Route::post('/products', [ProductController::class, 'store'])->middleware('auth')->name('products.store');
Route::post('/categories', [CategoryController::class, 'store'])->middleware('auth')->name('categories.store');