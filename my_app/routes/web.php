<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hacker',function() {
    return "Welcome Isaac into Laravel first project";
});

use App\Http\Controllers\HackerController;
Route::get('/hacker-profile',[HackerController::class,'show_profile']);
Route::get('/insert-profile',[HackerController::class,'insert_profile']);
Route::get('/register-hacker',[HackerController::class,'register_hacker']);
Route::post('/save-hacker',[HackerController::class,'save_hacker']);