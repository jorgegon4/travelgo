<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'paquete_id',
        'cantidad_personas',
        'total',
        'estado',
        'observaciones'
    ];

    protected $casts = [
        'total' => 'decimal:2'
    ];

    // Relación: Una reserva pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Relación: Una reserva pertenece a un paquete
    public function paquete()
    {
        return $this->belongsTo(Paquete::class);
    }
}
