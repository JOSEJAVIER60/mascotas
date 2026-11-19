<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\Visita;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /** Lista todas las solicitudes de adopción para revisión del administrador. */
    public function solicitudes()
    {
        $solicitudes = Solicitud::with('user')->latest()->get();
        return view('admin.solicitudes', compact('solicitudes'));
    }

    /** Aprueba una solicitud y marca la mascota correspondiente como Adoptada. */
    public function aprobar(Solicitud $solicitud)
    {
        $solicitud->update(['estado' => 'Aprobada']);
        Mascota::where('nombre', $solicitud->mascota)->update(['estado' => 'Adoptada']);

        return redirect()->route('admin.solicitudes')
            ->with('success', 'Solicitud aprobada y mascota marcada como adoptada.');
    }

    /** Rechaza una solicitud de adopción. */
    public function rechazar(Solicitud $solicitud)
    {
        $solicitud->update(['estado' => 'Rechazada']);

        return redirect()->route('admin.solicitudes')
            ->with('success', 'Solicitud rechazada correctamente.');
    }

    /** Muestra el formulario para programar una visita o entrevista. */
    public function visita()
    {
        return view('admin.visita');
    }

    /** Guarda la visita o entrevista programada en la base de datos. */
    public function guardarVisita(Request $request)
    {
        $datos = $request->validate([
            'fecha' => 'required|date',
            'hora'  => 'required',
            'tipo'  => 'required|string',
            'lugar' => 'required|string|max:150',
        ]);

        Visita::create($datos);

        return redirect()->route('admin.solicitudes')
            ->with('success', 'Visita o entrevista programada correctamente.');
    }
}
