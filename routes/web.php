<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardsController;
use App\Http\Controllers\MembersController;

Route::get('/', fn() => view('registerorlogin.welcome_user'));
Route::resource('boards', BoardsController::class);
Route::resource('members', MembersController::class);
Route::get('/login', fn() => view('registerorlogin.login'))->name('login');
Route::post('/login', [MembersController::class, 'login'])->name('login.post');
