<?php

use App\Http\Controllers\imageUpload1;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\imageUpload;

Route::get('/', function () {
    return view('welcome');
});


    
Route::get( "/login", [loginController:: class, "showLoginForm"])->name("login.form");
Route::post( "/login", [loginController:: class, "matchData"])->name("login.submit");