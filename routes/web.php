<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;


Route::get('/', function () {
    return view('welcome');
});

//login
Route::get('/login',[LoginController::class,'showlogin'])->name('login');
Route::post('/login/add',[LoginController::class,'user_login'])->name('login.add');

//Register
Route::get('/register',function(){
    return view('register');
})->name('register');

Route::post('/register',[RegisterController::class,'adduser'])->name('register.add');

//Dashboard
Route::get('/dashboard',function(){
              return view('dashboard');
})->middleware('auth')->name('dashboard');