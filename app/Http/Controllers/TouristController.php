<?php

namespace App\Http\Controllers;

use App\Models\Tourist;

class TouristController extends Controller
{
    /**
     * Mostrar todos los lugares turísticos.
     */
    public function index()
    {
        $places = Tourist::all();

        return view('tourists.index', compact('places'));
    }

    /**
     * Mostrar el detalle de un lugar turístico.
     */
    public function show($id)
    {
        $place = Tourist::find($id);

        if (!$place) {
            abort(404);
        }

        return view('tourists.show', compact('place'));
    }
}