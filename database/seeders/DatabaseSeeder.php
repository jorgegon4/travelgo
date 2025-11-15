<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Destino;
use App\Models\Paquete;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Crear usuarios de prueba
        $admin = User::create([
            'name' => 'Admin TravelGo',
            'email' => 'admin@travelgo.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin'
        ]);

        $cliente = User::create([
            'name' => 'Carlos Cliente',
            'email' => 'cliente@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'cliente'
        ]);

        // 2. Crear destinos
        $paris = Destino::create([
            'nombre' => 'París',
            'pais' => 'Francia',
            'descripcion' => 'La ciudad del amor, con la Torre Eiffel, el Louvre y una increíble gastronomía.',
            'imagen' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34',
            'activo' => true
        ]);

        $cartagena = Destino::create([
            'nombre' => 'Cartagena',
            'pais' => 'Colombia',
            'descripcion' => 'Ciudad amurallada con playas del Caribe, historia colonial y vida nocturna.',
            'imagen' => 'https://images.unsplash.com/photo-1568632234165-5d6c5d54a7c8',
            'activo' => true
        ]);

        $tokyo = Destino::create([
            'nombre' => 'Tokio',
            'pais' => 'Japón',
            'descripcion' => 'Metrópolis moderna con templos antiguos, tecnología de punta y cultura única.',
            'imagen' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf',
            'activo' => true
        ]);

        $cancun = Destino::create([
            'nombre' => 'Cancún',
            'pais' => 'México',
            'descripcion' => 'Playas de arena blanca, aguas turquesas y ruinas mayas cercanas.',
            'imagen' => 'https://images.unsplash.com/photo-1569623983972-e8f2b72a9b5e',
            'activo' => true
        ]);

        // 3. Crear paquetes (algunos con CUPOS CRÍTICOS para probar alertas)
        Paquete::create([
            'destino_id' => $paris->id,
            'titulo' => 'París Romántico 7 días',
            'descripcion' => 'Incluye vuelo, hotel 4 estrellas, desayunos y tour por la ciudad.',
            'precio_base' => 2500000,
            'duracion_dias' => 7,
            'fecha_inicio' => now()->addDays(30),
            'fecha_fin' => now()->addDays(37),
            'cupos_totales' => 50,
            'cupos_disponibles' => 8, // ⚠️ CRÍTICO - debe generar alerta
            'cupos_minimos_alerta' => 10,
            'activo' => true
        ]);

        Paquete::create([
            'destino_id' => $cartagena->id,
            'titulo' => 'Cartagena Todo Incluido 5 días',
            'descripcion' => 'Resort 5 estrellas en Bocagrande, comidas incluidas y excursiones.',
            'precio_base' => 1200000,
            'duracion_dias' => 5,
            'fecha_inicio' => now()->addDays(15),
            'fecha_fin' => now()->addDays(20),
            'cupos_totales' => 30,
            'cupos_disponibles' => 5, // ⚠️ CRÍTICO - debe generar alerta
            'cupos_minimos_alerta' => 8,
            'activo' => true
        ]);

        Paquete::create([
            'destino_id' => $tokyo->id,
            'titulo' => 'Japón Tradicional 10 días',
            'descripcion' => 'Tokio, Kioto y Osaka. Incluye JR Pass, hoteles y guía en español.',
            'precio_base' => 4500000,
            'duracion_dias' => 10,
            'fecha_inicio' => now()->addDays(45),
            'fecha_fin' => now()->addDays(55),
            'cupos_totales' => 20,
            'cupos_disponibles' => 18, // ✅ NORMAL - no genera alerta
            'cupos_minimos_alerta' => 5,
            'activo' => true
        ]);

        Paquete::create([
            'destino_id' => $cancun->id,
            'titulo' => 'Cancún Aventura 6 días',
            'descripcion' => 'Hotel en zona hotelera, snorkel en Cozumel y visita a Chichén Itzá.',
            'precio_base' => 1800000,
            'duracion_dias' => 6,
            'fecha_inicio' => now()->addDays(20),
            'fecha_fin' => now()->addDays(26),
            'cupos_totales' => 40,
            'cupos_disponibles' => 3, // ⚠️ MUY CRÍTICO - debe generar alerta
            'cupos_minimos_alerta' => 10,
            'activo' => true
        ]);

        $this->command->info('✅ Base de datos poblada correctamente!');
        $this->command->info('👤 Admin: admin@travelgo.com / 12345678');
        $this->command->info('👤 Cliente: cliente@gmail.com / 12345678');
    }
}