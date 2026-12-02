<?php

namespace App\Http\Controllers;
use App\Models\Voorstelling;
use Illuminate\Http\Request;

class VoorstellingController extends Controller
{
    public function index()
    {
        $voorstellingen = Voorstelling::all();
        return view('voorstellingen.index', compact('voorstellingen'));
    }
}
