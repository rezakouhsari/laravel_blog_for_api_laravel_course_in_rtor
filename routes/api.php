<?php

use Illuminate\Support\Facades\Route;
use \Illuminate\Http\Request;

Route::get('/', function () {
    return response()->json([
        "name"=>"reza kouhsari"
    ]);
});

Route::get('/courses/{slug}', function ($slug) {
    return response()->json(["course_name"=>$slug]);
});

Route::post('/data', function (Request $request) {
    return response()->json([
        "name_user"=>$request->name,
        "email_user"=>$request->email
    ]);
});
