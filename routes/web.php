<?php

use App\\Http\\Controllers\\CourseController;
use App\\Http\\Controllers\\StudentController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);
