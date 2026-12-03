<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\visita;

class AdoptanteController extends Controller
{
    /** Muestra el catálogo de mascotas disponibles para adopción. */
        /** Muestra el catálogo de mascotas disponibles con filtros por especie, raza y edad. */
    public function catalogo(Request $request)
    {
        $query = Mascota::where('estado', 'Disponible');

        if ($request->filled('especie')) {
            $query->where('especie', $request->especie);
        }
        if ($request->filled('raza')) {
            $query->where('raza', 'like', '%' . $request->raza . '%');
        }
        if ($request->filled('edad')) {
            $query->where('edad', '<=', (int) $request->edad);
        }

        $mascotas = $query->latest()->get();

        return view('adoptante.catalogo', compact('mascotas'));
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

        /** Lista las solicitudes y visitas programadas para el adoptante autenticado. */
    public function misSolicitudes()
    {
        $filas = Solicitud::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(fn ($s) => [$s->id, $s->mascota, $s->vivienda, $s->estado])
            ->toArray();

        $visitas = Visita::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(fn ($v) => [$v->id, $v->fecha, $v->hora, $v->tipo, $v->lugar])
            ->toArray();

        return view('adoptante.mis-solicitudes', compact('filas', 'visitas'));
    }

}
