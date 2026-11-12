<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefugioController extends Controller
{
    public function mascotas()
    {
        $filas = Mascota::where('user_id', Auth::id())
            ->get()
            ->map(fn ($m) => [$m->id, $m->nombre, $m->especie, $m->estado])
            ->toArray();

        return view('refugio.mascotas', compact('filas'));
    }

    public function registrar()
    {
        return view('refugio.registrar');
    }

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

        return redirect()->route('refugio.mascotas');
    }
}
