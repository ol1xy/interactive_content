<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;

Route::get('/', [FeedbackController::class, 'index'])->name('home');
Route::get('form', [FeedbackController::class, 'create'])->name('form.create');
Route::post('/form', [FeedbackController::class, 'store'])->name('form.store'); 
Route::get('/data', [FeedbackController::class, 'showData'])->name('data.show');

Route::get('/data/{feedback}', [FeedbackController::class, 'show'])->name('data.detail');
Route::get('/data/{feedback}/edit', [FeedbackController::class, 'edit'])->name('data.edit');
Route::put('/data/{feedback}', [FeedbackController::class, 'update'])->name('data.update');
Route::delete('/data/{feedback}', [FeedbackController::class, 'destroy'])->name('data.destroy');
Route::post('/data/{id}/restore', [FeedbackController::class, 'restore'])->name('data.restore');
Route::post('/data/{feedback}/notes', [FeedbackController::class, 'addNote'])->name('data.notes.store');