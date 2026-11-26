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
        Incidencia::created(['Protector averiado', 'Pues no funciona el proyector', 'Abierta']);
        Incidencia::created(['Ventana rota', 'Los niños rompieron una ventana', 'Cerrada']);
    }
}
