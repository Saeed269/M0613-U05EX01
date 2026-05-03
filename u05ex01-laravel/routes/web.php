<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FavoriteController;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Part 2 - Posts
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/update/{id}', [PostController::class, 'update'])->name('posts.update');
Route::get('/posts/delete/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');

// Part 3 - Favoritos
Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
Route::get('/favorites/save/{postId}', [FavoriteController::class, 'store'])->name('favorites.store');
Route::get('/favorites/list', [FavoriteController::class, 'favorites'])->name('favorites.list');
Route::get('/favorites/delete/{postId}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');