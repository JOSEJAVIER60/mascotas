<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\Visita;
use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    
    public function solicitudes()
    {
        $solicitudes = Solicitud::with('user')->latest()->get();
        return view('admin.solicitudes', compact('solicitudes'));
    }

    
    public function aprobar(Solicitud $solicitud)
    {
        $solicitud->update(['estado' => 'Aprobada']);
        Mascota::where('nombre', $solicitud->mascota)->update(['estado' => 'Adoptada']);

        return redirect()->route('admin.solicitudes')
            ->with('success', 'Solicitud aprobada y mascota marcada como adoptada.');
    }

   
    public function rechazar(Solicitud $solicitud)
    {
        $solicitud->update(['estado' => 'Rechazada']);

        return redirect()->route('admin.solicitudes')
            ->with('success', 'Solicitud rechazada correctamente.');
    }

    
      public function visita()
    {
        $adoptantes = User::where('rol', 'adoptante')->get();
        $filas = Visita::with('user')
            ->latest()
            ->get()
            ->map(fn ($v) => [$v->id, $v->user->name ?? 'Sin asignar', $v->fecha, $v->hora, $v->tipo, $v->lugar])
            ->toArray();

        return view('admin.visita', compact('adoptantes', 'filas'));
    }
   
     public function guardarVisita(Request $request)
    {
        $datos = $request->validate([
            'user_id' => 'required|exists:users,id',
            'fecha'   => 'required|date',
            'hora'    => 'required',
            'tipo'    => 'required|string',
            'lugar'   => 'required|string|max:150',
        ]);

        Visita::create($datos);

        return redirect()->route('admin.visita')
            ->with('success', 'Visita o entrevista programada y notificada al adoptante.');
    }
}
