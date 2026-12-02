<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptanteController extends Controller
{
    /** Muestra el catálogo de mascotas disponibles para adopción. */
    public function catalogo()
     {
        $filas = Solicitud::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(fn ($s) => [$s->id, $s->mascota, $s->vivienda, $s->estado])
            ->toArray();

        return view('adoptante.mis-solicitudes', compact('filas'));
    }

    /** Muestra el formulario de solicitud con las mascotas disponibles. */
    public function solicitud()
    {
        $mascotas = Mascota::where('estado', 'Disponible')->pluck('nombre')->toArray();
        return view('adoptante.solicitud', compact('mascotas'));
    }

    /** Valida y registra la solicitud de adopción del usuario autenticado. */
    public function guardarSolicitud(Request $request)
    {
        $datos = $request->validate([
            'mascota'  => 'required|string',
            'motivo'   => 'required|string',
            'vivienda' => 'required|string',
        ]);

        $datos['user_id'] = Auth::id();
        Solicitud::create($datos);

        return redirect()->route('adoptante.catalogo')
            ->with('success', 'Solicitud de adopción enviada con éxito.');
    }
}
