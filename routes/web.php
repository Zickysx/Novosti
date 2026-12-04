<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/category', [ArticleController::class, 'categories'])->name('categories');
Route::get('/category/{id}', [ArticleController::class, 'showByCategory'])->name('category.show');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:journalist,admin')->group(function () {
        Route::get('/journalist', [ArticleController::class, 'create'])->name('journalist');
        Route::post('/journalist', [ArticleController::class, 'store'])->name('articles.store');
        Route::delete('/articles/{id}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::patch('/user/{user}/role', [AdminController::class, 'updateRole'])->name('updateRole');
        Route::patch('/article/{article}/publish', [AdminController::class, 'publish'])->name('publish');
        Route::patch('/article/{article}/unpublish', [AdminController::class, 'unpublish'])->name('unpublish');
        Route::delete('/article/{article}', [AdminController::class, 'destroy'])->name('destroy');
    });
});
