<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptanteController extends Controller
{
    public function catalogo()
    {
        $filas = Mascota::where('estado', 'Disponible')
            ->get()
            ->map(fn ($m) => [$m->nombre, $m->especie, $m->raza, $m->edad . ' meses'])
            ->toArray();

        return view('adoptante.catalogo', compact('filas'));
    }

    public function solicitud()
    {
        $mascotas = Mascota::where('estado', 'Disponible')->pluck('nombre')->toArray();

        return view('adoptante.solicitud', compact('mascotas'));
    }

    public function guardarSolicitud(Request $request)
    {
        $datos = $request->validate([
            'mascota'  => 'required|string',
            'motivo'   => 'required|string',
            'vivienda' => 'required|string',
        ]);

        $datos['user_id'] = Auth::id();
        Solicitud::create($datos);

        return redirect()->route('adoptante.catalogo');
    }
}
