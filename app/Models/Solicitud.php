<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    protected $fillable = ['user_id', 'mascota', 'motivo', 'vivienda', 'estado'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
