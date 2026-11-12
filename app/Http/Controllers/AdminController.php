<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function solicitudes()
    {
        $filas = [
            [1, 'Ana Torres', 'Luna', 'Pendiente'],
            [2, 'Luis Ramos', 'Max', 'En evaluación'],
        ];

        return view('admin.solicitudes', compact('filas'));
    }

    public function visita()
    {
        return view('admin.visita');
    }
}
