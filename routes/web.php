<?php

use App\Models\Voorstelling;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoorstellingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/voorstellingen', [VoorstellingController::class, 'index']);
Route::get('/voorstellingen/{voorstelling}', [VoorstellingController::class, 'show']);