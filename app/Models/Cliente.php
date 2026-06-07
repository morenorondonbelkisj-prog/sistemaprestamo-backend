<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'id_persona'; // Su PK es la FK de Persona
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_persona', 'linea_credito_aprobada', 'linea_credito_disponible', 'estado_cuenta'];

    // Relación de Herencia: Un Cliente "pertenece a" una Persona base
    public function datosCiviles()
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    // Un cliente puede tener muchos préstamos (1:N)
    public function prestamos()
    {
        return $this->hasMany(PrestamoFinanciero::class, 'id_cliente', 'id_persona');
    }
}