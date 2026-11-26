<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class usuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Creamos alumnos de prueba
        User::created(['alumno', 'alumno@example.com', 'Password123' , 'socio']);
        User::created(['gestor', 'gestor@example.es', 'Passsw0rd123!' , 'gestor']);
    }
}
