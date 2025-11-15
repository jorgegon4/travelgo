<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alertas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paquete_id')->constrained('paquetes')->onDelete('cascade');
            
            $table->string('tipo'); // "cupo_critico", "fecha_proxima", etc.
            $table->text('mensaje');
            $table->boolean('leida')->default(false);
            $table->timestamp('fecha_generada')->useCurrent();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('alertas');
    }
};