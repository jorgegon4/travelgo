<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AlertaService;
use App\Models\Paquete;
use App\Models\Destino;
use App\Models\Alerta;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AlertaServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $alertaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->alertaService = new AlertaService();
    }

    /** @test */
    public function genera_alerta_cuando_cupos_son_criticos()
    {
        // Arrange: Crear un destino y paquete con cupos críticos
        $destino = Destino::create([
            'nombre' => 'Test Destino',
            'pais' => 'Colombia',
            'descripcion' => 'Destino de prueba',
            'activo' => true
        ]);

        $paquete = Paquete::create([
            'destino_id' => $destino->id,
            'titulo' => 'Paquete Test',
            'descripcion' => 'Descripción test',
            'precio_base' => 1000000,
            'duracion_dias' => 5,
            'fecha_inicio' => now()->addDays(10),
            'fecha_fin' => now()->addDays(15),
            'cupos_totales' => 20,
            'cupos_disponibles' => 5, // CRÍTICO
            'cupos_minimos_alerta' => 10, // Debe generar alerta
            'activo' => true
        ]);

        // Act: Ejecutar el método del service
        $alerta = $this->alertaService->verificarYGenerarAlerta($paquete);

        // Assert: Verificar que se creó la alerta
        $this->assertNotNull($alerta, 'Debería haberse creado una alerta');
        $this->assertEquals('cupo_critico', $alerta->tipo);
        $this->assertStringContainsString('Paquete Test', $alerta->mensaje);
        $this->assertFalse($alerta->leida);
        
        // Verificar en BD
        $this->assertDatabaseHas('alertas', [
            'paquete_id' => $paquete->id,
            'tipo' => 'cupo_critico',
            'leida' => false
        ]);
    }

    /** @test */
    public function no_genera_alerta_cuando_cupos_son_suficientes()
    {
        // Arrange: Paquete con cupos suficientes
        $destino = Destino::create([
            'nombre' => 'Test Destino 2',
            'pais' => 'México',
            'descripcion' => 'Destino de prueba 2',
            'activo' => true
        ]);

        $paquete = Paquete::create([
            'destino_id' => $destino->id,
            'titulo' => 'Paquete Normal',
            'descripcion' => 'Descripción test',
            'precio_base' => 2000000,
            'duracion_dias' => 7,
            'fecha_inicio' => now()->addDays(20),
            'fecha_fin' => now()->addDays(27),
            'cupos_totales' => 50,
            'cupos_disponibles' => 40, // NO CRÍTICO
            'cupos_minimos_alerta' => 10,
            'activo' => true
        ]);

        // Act
        $alerta = $this->alertaService->verificarYGenerarAlerta($paquete);

        // Assert: No debe crear alerta
        $this->assertNull($alerta, 'No debería crear alerta con cupos suficientes');
        $this->assertEquals(0, Alerta::count(), 'No debe haber alertas en BD');
    }

    /** @test */
    public function no_duplica_alertas_existentes()
    {
        // Arrange: Crear paquete crítico
        $destino = Destino::create([
            'nombre' => 'Test Destino 3',
            'pais' => 'Francia',
            'descripcion' => 'Destino de prueba 3',
            'activo' => true
        ]);

        $paquete = Paquete::create([
            'destino_id' => $destino->id,
            'titulo' => 'Paquete Crítico',
            'descripcion' => 'Descripción test',
            'precio_base' => 3000000,
            'duracion_dias' => 10,
            'fecha_inicio' => now()->addDays(30),
            'fecha_fin' => now()->addDays(40),
            'cupos_totales' => 30,
            'cupos_disponibles' => 3,
            'cupos_minimos_alerta' => 10,
            'activo' => true
        ]);

        // Act: Generar alerta dos veces
        $alerta1 = $this->alertaService->verificarYGenerarAlerta($paquete);
        $alerta2 = $this->alertaService->verificarYGenerarAlerta($paquete);

        // Assert: Debe retornar la misma alerta, no crear duplicado
        $this->assertEquals($alerta1->id, $alerta2->id, 'No debe duplicar alertas');
        $this->assertEquals(1, Alerta::count(), 'Solo debe existir 1 alerta');
    }
}
