<?php

use App\Http\Controllers\AuthController;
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

Route::get('/products',function (){
 return view('users.products');
})->middleware('auth')->name('products');