<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoorstellingController;
use App\Models\Voorstelling;
use App\Models\Genre;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/voorstellingen', VoorstellingController::class);

Route::resource('/genres', GenreController::class);