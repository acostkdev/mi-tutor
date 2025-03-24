<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    protected $table = 'actividades';
    protected $primaryKey = 'idActividad';
    public $timestamps = true;
    protected $fillable = [
        'nombre',
        'descripcion'
    ];
}
