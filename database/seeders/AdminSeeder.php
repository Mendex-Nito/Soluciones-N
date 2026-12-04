<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Usuario::firstOrCreate(
            ['correo' => 'admin@solucionesn.com'],
            ['nombre' => 'Administrador', 'password' => 'Admin12345!', 'estado' => true]
        );

        $rol = Rol::where('tipo_de_rol', 'administrador')->firstOrFail();

        $admin->roles()->syncWithoutDetaching([
            $rol->id_rol => ['Descripcion' => 'Administrador del sistema'],
        ]);
    }
}
