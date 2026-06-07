<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestamoFinanciero extends Model
{
    protected $table = 'prestamo_financiero';
    public $timestamps = false;

    protected $fillable = [
        'id_cliente', 'id_empleado', 'rif_comercio', 'id_fiador', 
        'monto_total_usd', 'monto_inicial_usd', 'fecha_solicitud', 'estado'
    ];

    // El préstamo pertenece a un cliente específico
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_persona');
    }

    // RELACIÓN DE COMPOSICIÓN: El préstamo es dueño absoluto de sus 4 cuotas
    public function cuotas()
    {
        return $this->hasMany(Cuota::class, 'id_prestamo');
    }
}