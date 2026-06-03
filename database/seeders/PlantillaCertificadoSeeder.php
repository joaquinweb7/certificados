<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PlantillaCertificadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('certificados_plantillas')->insert([
            'nombre' => 'NOMBRE 1',
            'imagen' => 'path/to/image1',
            'nombre_estudiante_x' => 1275,
            'nombre_estudiante_y' => 1650,
            'nombre_curso_x' => 1275,
            'nombre_curso_y' => 1800,
            'qr_x' => 2200,
            'qr_y' => 3000,
            'codigo_x' => 1275,
            'codigo_y' => 3100,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('certificados_plantillas')->insert([
            'nombre' => 'NOMBRE 2',
            'imagen' => 'path/to/image2',
            'nombre_estudiante_x' => 1275,
            'nombre_estudiante_y' => 1600,
            'nombre_curso_x' => 1275,
            'nombre_curso_y' => 1750,
            'qr_x' => 2100,
            'qr_y' => 2900,
            'codigo_x' => 1275,
            'codigo_y' => 3050,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('certificados_plantillas')->insert([
            'nombre' => 'NOMBRE 3',
            'imagen' => 'path/to/image3',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
