<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

// Show all messages
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

// Handle form submission
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
