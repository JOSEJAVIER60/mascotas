<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Visita;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function solicitudes()
    {
        $filas = Solicitud::with('user')
            ->get()
            ->map(fn ($s) => [$s->id, $s->user->name, $s->mascota, $s->estado])
            ->toArray();

        return view('admin.solicitudes', compact('filas'));
    }

    public function visita()
    {
        return view('admin.visita');
    }

    public function guardarVisita(Request $request)
    {
        $datos = $request->validate([
            'fecha' => 'required|date',
            'hora'  => 'required',
            'tipo'  => 'required|string',
            'lugar' => 'required|string|max:150',
        ]);

        Visita::create($datos);

        return redirect()->route('admin.solicitudes');
    }
}
