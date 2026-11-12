<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RefugioController extends Controller
{
    public function mascotas()
    {
        $filas = [
            [1, 'Luna', 'Perro', 'Disponible'],
            [2, 'Mina', 'Gato', 'Adoptada'],
        ];

        return view('refugio.mascotas', compact('filas'));
    }

    public function registrar()
    {
        return view('refugio.registrar');
    }
}
