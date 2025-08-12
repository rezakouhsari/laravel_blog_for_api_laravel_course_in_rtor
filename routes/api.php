<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\CourseController;



Route::apiResource('course', CourseController::class);

