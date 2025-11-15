<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paquete extends Model
{
    use HasFactory;

    protected $fillable = [
        'destino_id',
        'titulo',
        'descripcion',
        'precio_base',
        'duracion_dias',
        'fecha_inicio',
        'fecha_fin',
        'cupos_totales',
        'cupos_disponibles',
        'cupos_minimos_alerta',
        'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'precio_base' => 'decimal:2',
        'activo' => 'boolean'
    ];

    // Relación: Un paquete pertenece a un destino
    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }

    // Relación: Un paquete tiene muchas reservas
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    // Relación: Un paquete puede tener muchas alertas
    public function alertas()
    {
        return $this->hasMany(Alerta::class);
    }

    // Método útil para verificar si el paquete está en nivel crítico
    public function esCritico()
    {
        return $this->cupos_disponibles <= $this->cupos_minimos_alerta;
    }
}