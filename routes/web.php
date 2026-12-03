<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoorstellingController;
use App\Http\Controllers\GenreController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('/voorstellingen', VoorstellingController::class);

Route::resource('/genres', GenreController::class);