<?php

namespace Database\Seeders;

use App\Models\Incidencia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IncidenciasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Creamos las incidencias de prueba
        Incidencia::create([
            'titulo' => 'Protector averiado',
            'descripcion' => 'Pues no funciona el proyector',
            'estado' => 'Abierta'
        ]);

        Incidencia::create([
            'titulo' => 'Ventana rota',
            'descripcion' => 'Los niños rompieron una ventana',
            'estado' => 'Cerrada'
        ]);
    }
}
