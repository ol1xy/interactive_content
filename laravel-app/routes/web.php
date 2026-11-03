<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;

Route::get('/', [FeedbackController::class, 'index'])->name('home');
Route::get('form', [FeedbackController::class, 'create'])->name('form.create');
Route::post('/form', [FeedbackController::class, 'store'])->name('form.store'); 
 Route::get('/data', [FeedbackController::class, 'showData'])->name('data.show');