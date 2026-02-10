<?php

use App\Http\Controllers\AuthControoller;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'showAll'])->name('products');

Route::get('/auth/login', [AuthControoller::class, 'loginView'])->name('auth.login');
Route::get('/auth/register', [AuthControoller::class, 'registerView'])->name('auth.register');
Route::post('/auth/login', [AuthControoller::class, 'login'])->name('auth.login');
Route::post('/auth/register', [AuthControoller::class, 'register'])->name('auth.register');


Route::put('/favorite/{product}', [FavoriteController::class, 'ToggleFavorite'])->name('favorite.toggle');
Route::get('/favorite/', [FavoriteController::class, 'listFavorites'])->name('favorite.list');