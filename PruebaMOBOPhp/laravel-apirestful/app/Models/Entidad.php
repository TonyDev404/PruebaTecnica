<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entidad extends Model
{
    use HasFactory;
    //Creamos el modelo con los campos que tenemos en la tabla

    protected $table = 'entidades';

    //Lo ponemos en false porque no trabajamos con creat_on
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'fecha_creacion'
    ];
}
