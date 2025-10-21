<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TenoController;

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/teno', [TenoController::class, 'index'])->name('teno.index');
