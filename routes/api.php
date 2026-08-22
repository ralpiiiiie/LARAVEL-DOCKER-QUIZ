<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('students/statistics', [StudentController::class, 'statistics']);
Route::apiResource('students', StudentController::class)->except(['create', 'edit']);