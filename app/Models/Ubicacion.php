<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $table = 'ubicacions';

    protected $fillable = [
        'nombre_area',
        'capacidad'
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }
}