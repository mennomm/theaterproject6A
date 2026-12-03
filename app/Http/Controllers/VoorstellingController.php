<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Voorstelling;

class VoorstellingController extends Controller
{
   public function index(Request $request)
{
    $query = Voorstelling::with('genre');

    if ($request->filled('zoek')) {
        $query->where('titel', 'like', '%' . $request->zoek . '%');
    }

    if ($request->filled('genre')) {
        $query->where('genre_id', $request->genre);
    }

    $voorstellingen = $query->get();
    $genres = \App\Models\Genre::all();

    return view('voorstellingen.index', compact('voorstellingen', 'genres'));
}

    public function show(Voorstelling $voorstelling) 
    {
        $voorstelling->load(['genre', 'speeldatums']);

        return view('voorstellingen.show', compact('voorstelling'));
    }
}
