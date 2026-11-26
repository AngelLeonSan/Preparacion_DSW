<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidencia extends Model
{
    //Decalramos los campos necesarios
    protected $fillable = ['titulo', 'descripcion', 'estado'];
}
