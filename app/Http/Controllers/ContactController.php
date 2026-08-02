<?php

namespace App\Http\Controllers;

use App\Models\Tourist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- agrega esta línea

class ContactController extends Controller
{
    /**
     * Mostrar el formulario de contacto.
     */
    public function create(Request $request)
    {
        $place = null;

        // Verificar si se recibió el ID del lugar turístico
        if ($request->has('tourist')) {
            $place = Tourist::find($request->tourist);
        }

        return view('contact', compact('place'));
    }

    /**
     * Procesar el formulario de contacto.
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email',
        'message' => 'required|string|max:500',
    ]);


    $contacto = [
        'id' => uniqid(),
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
        'created_at' => now()->format('Y-m-d H:i:s')
    ];


    // Leer archivo JSON existente
    $contactos = [];

    if (Storage::exists('contactos.json')) {
        $contactos = json_decode(
            Storage::get('contactos.json'),
            true
        );
    }


    // Agregar nuevo contacto
    $contactos[] = $contacto;


    // Guardar nuevamente
    Storage::put(
        'contactos.json',
        json_encode($contactos, JSON_PRETTY_PRINT)
    );


    return redirect()
        ->route('tourists.index')
        ->with(
            'success',
            '¡Tu solicitud de información fue enviada correctamente!'
        );
}
}