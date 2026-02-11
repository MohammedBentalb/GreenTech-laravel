<?php

use App\Http\Controllers\AuthControoller;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix("products")->group(function(){
    Route::get('/', [ProductController::class, 'showAll'])->name('products');
    Route::get('/{product}', [ProductController::class, 'show'])->name('product.show');
});

Route::middleware("auth")->group(function(){
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::prefix("dashboard")->group(function(){
        Route::prefix('products')->group(function(){ 
            Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard.products');
            Route::get('/create', [ProductController::class, 'creatView'])->name('products.create');
            Route::post('/', [ProductController::class, 'create'])->name('products.store');
            Route::get('/{product}/edit', [ProductController::class, 'updateView'])->name('products.edit');
            Route::put('/{product}', [ProductController::class, 'update'])->name('products.update');
        });
        Route::get('/users', [UserController::class, 'showAll'])->name('dashboard.users');
        Route::put('/users/{user}/roles', [UserController::class, 'ModifyRoles'])->name('users.roles.update');
    });
    
    Route::prefix("favorite")->group(function(){
        Route::put('/{product}', [FavoriteController::class, 'ToggleFavorite'])->name('favorite.toggle');
        Route::get('/', [FavoriteController::class, 'listFavorites'])->name('favorite.list');
    });
});

Route::prefix('auth')->group(function(){
    Route::get('/login', [AuthControoller::class, 'loginView'])->name('login');
    Route::get('/register', [AuthControoller::class, 'registerView'])->name('register');
    Route::post('/login', [AuthControoller::class, 'login'])->name('auth.login');
    Route::post('/register', [AuthControoller::class, 'register'])->name('auth.register');
    Route::post('/logout', [AuthControoller::class, 'logout'])->name('auth.logout');
});
    
