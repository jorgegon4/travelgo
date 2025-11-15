<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Destino;
use App\Models\Paquete;
use App\Models\Reserva;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReservaTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function usuario_puede_crear_reserva()
    {
        // Arrange: Crear usuario y paquete
        $user = User::factory()->create(['role' => 'cliente']);
        
        $destino = Destino::create([
            'nombre' => 'París',
            'pais' => 'Francia',
            'descripcion' => 'Ciudad del amor',
            'activo' => true
        ]);

        $paquete = Paquete::create([
            'destino_id' => $destino->id,
            'titulo' => 'París Romántico',
            'descripcion' => 'Tour completo',
            'precio_base' => 2500000,
            'duracion_dias' => 7,
            'fecha_inicio' => now()->addDays(30),
            'fecha_fin' => now()->addDays(37),
            'cupos_totales' => 20,
            'cupos_disponibles' => 15,
            'cupos_minimos_alerta' => 5,
            'activo' => true
        ]);

        // Act: Hacer una reserva
        $response = $this->actingAs($user)->post(route('reservas.store'), [
            'paquete_id' => $paquete->id,
            'cantidad_personas' => 3
        ]);

        // Assert: Verificar redirección y datos
        $response->assertRedirect();
        
        $this->assertDatabaseHas('reservas', [
            'usuario_id' => $user->id,
            'paquete_id' => $paquete->id,
            'cantidad_personas' => 3,
            'total' => 7500000, // 3 * 2500000
            'estado' => 'pendiente'
        ]);

        // Verificar que se redujeron los cupos
        $paquete->refresh();
        $this->assertEquals(12, $paquete->cupos_disponibles, 'Los cupos deben reducirse');
    }

    /** @test */
    public function no_puede_reservar_si_no_hay_cupos()
    {
        // Arrange: Paquete sin cupos
        $user = User::factory()->create(['role' => 'cliente']);
        
        $destino = Destino::create([
            'nombre' => 'Tokio',
            'pais' => 'Japón',
            'descripcion' => 'Ciudad tecnológica',
            'activo' => true
        ]);

        $paquete = Paquete::create([
            'destino_id' => $destino->id,
            'titulo' => 'Tokio Tech',
            'descripcion' => 'Tour tecnológico',
            'precio_base' => 4000000,
            'duracion_dias' => 10,
            'fecha_inicio' => now()->addDays(40),
            'fecha_fin' => now()->addDays(50),
            'cupos_totales' => 10,
            'cupos_disponibles' => 2, // Solo 2 cupos
            'cupos_minimos_alerta' => 5,
            'activo' => true
        ]);

        // Act: Intentar reservar más cupos de los disponibles
        $response = $this->actingAs($user)->post(route('reservas.store'), [
            'paquete_id' => $paquete->id,
            'cantidad_personas' => 5 // Más de los disponibles
        ]);

        // Assert: Debe regresar con error
        $response->assertSessionHas('error');
        $this->assertEquals(0, Reserva::count(), 'No debe crear la reserva');
        
        // Cupos no deben cambiar
        $paquete->refresh();
        $this->assertEquals(2, $paquete->cupos_disponibles);
    }

    /** @test */
    public function genera_alerta_despues_de_reserva_critica()
    {
        // Arrange: Paquete cerca del límite
        $user = User::factory()->create(['role' => 'cliente']);
        
        $destino = Destino::create([
            'nombre' => 'Cancún',
            'pais' => 'México',
            'descripcion' => 'Playas paradisíacas',
            'activo' => true
        ]);

        $paquete = Paquete::create([
            'destino_id' => $destino->id,
            'titulo' => 'Cancún Playa',
            'descripcion' => 'Todo incluido',
            'precio_base' => 1800000,
            'duracion_dias' => 6,
            'fecha_inicio' => now()->addDays(20),
            'fecha_fin' => now()->addDays(26),
            'cupos_totales' => 40,
            'cupos_disponibles' => 12,
            'cupos_minimos_alerta' => 10, // Límite crítico
            'activo' => true
        ]);

        // Act: Reservar para bajar a cupos críticos
        $this->actingAs($user)->post(route('reservas.store'), [
            'paquete_id' => $paquete->id,
            'cantidad_personas' => 5 // Dejará en 7 cupos
        ]);

        // Assert: Debe generar alerta
        $this->assertDatabaseHas('alertas', [
            'paquete_id' => $paquete->id,
            'tipo' => 'cupo_critico',
            'leida' => false
        ]);
    }
}