<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PostController;

Route::get('/', [PostController::class,"index"]);  // index
Route::get('/{id}', [PostController::class,"show"]);  // show
Route::post('/', [PostController::class,"store"]);  // store
Route::put('/{id}', [PostController::class,"update"]);  // update
Route::delete('/{id}', [PostController::class,"delete"]);  // delete





