<?php

use App\Http\Controllers\Api\FeedbackApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('feedbacks', FeedbackApiController::class);
