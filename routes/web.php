<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\ImageController::class, 'index'])->name('images.index');
Route::post('/upload', [App\Http\Controllers\ImageController::class, 'upload'])->name('images.upload');
