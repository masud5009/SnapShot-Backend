<?php

use App\Http\Controllers\Api\UploadController;
use Illuminate\Support\Facades\Route;

Route::post('/snapshot/upload', UploadController::class)
    ->middleware('throttle:snapshot-upload')
    ->name('api.snapshot.upload');
