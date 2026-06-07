<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class Persona extends Model
{
    // Nombre de la tabla exacta en PostgreSQL
    protected $table = 'persona';

    // Campos comunes de la entidad civil
    protected $fillable = ['cedula', 'nombre', 'email', 'telefono'];

    // Desactivamos los timestamps porque no los creamos en la base de datos
    public $timestamps = false;
}