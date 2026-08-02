<?php

namespace App\Http\Controllers;

use App\Models\Tourist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ContactController extends Controller
{
    /**
     * Mostrar el formulario de contacto.
     */
    public function create(Request $request)
    {
        $place = null;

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


        $ruta = database_path('json/contactos.json');


        if (!File::exists(database_path('json'))) {
            File::makeDirectory(
                database_path('json'),
                0755,
                true
            );
        }


        $contactos = [];

        if (File::exists($ruta)) {
            $contactos = json_decode(
                File::get($ruta),
                true
            );

            if (!is_array($contactos)) {
                $contactos = [];
            }
        }


        $contactos[] = $contacto;


        File::put(
            $ruta,
            json_encode(
                $contactos,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );


        return redirect()
            ->route('tourists.index')
            ->with(
                'success',
                '¡Tu solicitud de información fue enviada correctamente!'
            );
    }
}