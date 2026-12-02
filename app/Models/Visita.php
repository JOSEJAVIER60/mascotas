<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visita extends Model
{
    protected $fillable = ['user_id', 'fecha', 'hora', 'tipo', 'lugar'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
