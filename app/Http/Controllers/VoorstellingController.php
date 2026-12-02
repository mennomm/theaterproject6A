<?php

namespace App\Http\Controllers;

use App\Models\Voorstelling;

class VoorstellingController extends Controller
{
    public function index()
    {
        $voorstellingen = Voorstelling::all();

        return view('voorstellingen.index', compact('voorstellingen'));
    }

    public function show(Voorstelling $voorstelling) 
    {
        $voorstelling->load(['genre', 'speeldatums']);

        return view('voorstellingen.show', compact('voorstelling'));
    }
}
