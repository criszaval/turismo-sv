<?php

namespace App\Models;

class Tourist
{
    /**
     * Obtener todos los lugares turísticos.
     */
    public static function all()
    {
        $path = database_path('json/tourists.json');

        if (!file_exists($path)) {
            return [];
        }

        $json = file_get_contents($path);

        return json_decode($json, true);
    }


    /**
     * Buscar un lugar turístico por su ID.
     */
    public static function find($id)
    {
        $places = self::all();

        foreach ($places as $place) {
            if ($place['id'] == $id) {
                return $place;
            }
        }

        return null;
    }
}