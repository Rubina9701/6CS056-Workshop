<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Student routes
Route::get(
    '/students/data',
    [StudentController::class, 'data']
)->name('students.data');

Route::resource('students', StudentController::class);

// Course routes
Route::get(
    'courses/search',
    [CourseController::class, 'search']
)->name('courses.search');

Route::resource('courses', CourseController::class);
