<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('paquetes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destino_id')->constrained('destinos')->onDelete('cascade');
            $table->string('titulo'); // "Tour París 5 días"
            $table->text('descripcion');
            $table->decimal('precio_base', 10, 2); // Precio por persona
            $table->integer('duracion_dias');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            // ESTO ES CLAVE PARA LAS ALERTAS ⚠️
            $table->integer('cupos_totales'); // Ej: 50 personas
            $table->integer('cupos_disponibles'); // Ej: 15 personas
            $table->integer('cupos_minimos_alerta')->default(10); // Alerta cuando queden 10 o menos
            
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('paquetes');
    }
};