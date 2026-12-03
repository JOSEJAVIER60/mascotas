<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefugioController extends Controller
{
    
    public function mascotas()
    {
        $mascotas = Mascota::where('user_id', Auth::id())->latest()->get();
        return view('refugio.mascotas', compact('mascotas'));
    }

    
    public function eliminar(Mascota $mascota)
    {
        if ($mascota->user_id === Auth::id()) {
            $mascota->delete();
        }

        return redirect()->route('refugio.mascotas')
            ->with('success', 'Mascota eliminada del registro.');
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
            'sexo'       => 'required|string',
            'raza'       => 'required|string|max:100',
            'edad'       => 'required|integer|min:0',
            'caracter'   => 'required|string',
            'requisitos' => 'required|string',
            'foto'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('mascotas', 'public');
        }

        $datos['user_id'] = Auth::id();
        Mascota::create($datos);

        return redirect()->route('refugio.mascotas')
            ->with('success', 'Mascota registrada correctamente con su fotografía.');
    }

}
