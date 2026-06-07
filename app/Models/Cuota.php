<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuota extends Model
{
    protected $table = 'cuota';
    protected $primaryKey = 'id_cuota';
    public $timestamps = false;

    protected $fillable = ['id_prestamo', 'numero_cuota', 'monto_base_usd', 'monto_mora_usd', 'fecha_vencimiento', 'estado'];

    // Una cuota pertenece obligatoriamente a un préstamo madre
    public function prestamo()
    {
        return $this->belongsTo(PrestamoFinanciero::class, 'id_prestamo');
    }
}