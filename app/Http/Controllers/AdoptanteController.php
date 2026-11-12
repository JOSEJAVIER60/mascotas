<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdoptanteController extends Controller
{
    public function catalogo()
    {
        $filas = [
            ['Luna', 'Perro', 'Mestizo', '2 años'],
            ['Mina', 'Gato', 'Siamés', '1 año'],
        ];

        return view('adoptante.catalogo', compact('filas'));
    }

    public function solicitud()
    {
        return view('adoptante.solicitud');
    }
}
