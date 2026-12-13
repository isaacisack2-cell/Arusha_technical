<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student_registration_controller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/student-registration',[student_registration_controller::class,'student_registration_form']);