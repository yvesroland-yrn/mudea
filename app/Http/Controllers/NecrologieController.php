<?php

namespace App\Http\Controllers;

use App\Models\Necrologie;

class NecrologieController extends Controller
{
    public function index()
    {
        return view('pages.necrologie.index', [
            'avis' => Necrologie::publie()->latest('date_deces')->latest()->paginate(12),
        ]);
    }

    public function show(string $slug)
    {
        $avis = Necrologie::publie()->where('slug', $slug)->firstOrFail();

        return view('pages.necrologie.show', [
            'avis' => $avis,
            'autres' => Necrologie::publie()->where('id', '!=', $avis->id)->latest('date_deces')->take(3)->get(),
        ]);
    }
}
