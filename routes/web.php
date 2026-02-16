<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', fn () => view('pages.home'));
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/reservasi', fn () => view('pages.reservation'));
Route::get('/tentang', fn () => view('pages.about'));

// Auth pages
Route::get('/login', fn () => view('pages.login'))->name('login');
Route::get('/register', fn () => view('pages.register'))->name('register');

// Auth actions
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
