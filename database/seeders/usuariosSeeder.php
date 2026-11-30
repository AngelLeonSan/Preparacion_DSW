<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class usuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Creamos alumnos de prueba
        User::create([
            'name' => 'alumno',
            'email' => 'alumno@example.com',
            'password' => Hash::make('Password123'),
            'rol' => 'socio'
        ]);
        User::create([
            'name' => 'gestor',
            'email' =>  'gestor@example.es',
            'password' => Hash::make('Password123'),
            'rol' => 'gestor'
        ]);
    }
}
