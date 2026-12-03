<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $fillable = [
        'user_id', 
        'nombre', 
        'especie', 
        'raza',
        'edad', 
        'caracter', 
        'requisitos', 
        'foto', 
        'estado',
    ];
}
