<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [StudentController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('/dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('student', [StudentController::class]);
});

require __DIR__.'/auth.php';



