<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['administrador', 'cliente', 'postulante'] as $rol) {
            Rol::firstOrCreate(['tipo_de_rol' => $rol]);
        }
    }
}
