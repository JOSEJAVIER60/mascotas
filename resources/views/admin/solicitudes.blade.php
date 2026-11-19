<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefugioController extends Controller
{
    /** Lista las mascotas registradas por el refugio autenticado. */
    public function mascotas()
    {
        $filas = Mascota::where('user_id', Auth::id())
            ->get()
            ->map(fn ($m) => [$m->id, $m->nombre, $m->especie, $m->estado])
            ->toArray();

        return view('refugio.mascotas', compact('filas'));
    }

    /** Muestra el formulario para registrar una nueva mascota. */
    public function registrar()
    {
        return view('refugio.registrar');
    }

    /** Valida y guarda una nueva mascota en la base de datos. */
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre'     => 'required|string|max:100',
            'especie'    => 'required|string',
            'raza'       => 'required|string|max:100',
            'edad'       => 'required|integer|min:0',
            'caracter'   => 'required|string',
            'requisitos' => 'required|string',
        ]);

        $datos['user_id'] = Auth::id();
        Mascota::create($datos);

        return redirect()->route('refugio.mascotas')
            ->with('success', 'Mascota registrada correctamente.');
    }
}
