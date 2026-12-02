<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// public part of post
Route::get('/', [PostController::class, 'publicIndex'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// post management
Route::prefix('admin/posts')->name('admin.posts.')->group(function () {
    Route::get('/', [PostController::class, 'adminIndex'])->name('index');
    Route::get('/create', [PostController::class, 'create'])->name('create');
    Route::post('/', [PostController::class, 'store'])->name('store');
    Route::get('/{post}/edit', [PostController::class, 'edit'])->name('edit');
    Route::put('/{post}', [PostController::class, 'update'])->name('update');
    Route::patch('/{post}/publish', [PostController::class, 'publish'])->name('publish');
    Route::patch('/{post}/unpublish', [PostController::class, 'unpublish'])->name('unpublish');
    Route::delete('/{post}', [PostController::class, 'destroy'])->name('destroy');
});
