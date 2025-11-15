<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerta extends Model
{
    use HasFactory;

    protected $fillable = [
        'paquete_id',
        'tipo',
        'mensaje',
        'leida',
        'fecha_generada'
    ];

    protected $casts = [
        'leida' => 'boolean',
        'fecha_generada' => 'datetime'
    ];

    // Relación: Una alerta pertenece a un paquete
    public function paquete()
    {
        return $this->belongsTo(Paquete::class);
    }

    // Scope para obtener solo alertas no leídas
    public function scopeNoLeidas($query)
    {
        return $query->where('leida', false);
    }
}