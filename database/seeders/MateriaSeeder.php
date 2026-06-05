<?php

namespace Database\Seeders;

use App\Models\Materia;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        $materias = [
            ['nombre' => 'Programación Avanzada', 'docente' => 'Ing. Ramírez', 'semestre' => 5, 'nota' => 88, 'creditos' => 4],
            ['nombre' => 'Base de Datos II', 'docente' => 'Lic. Salazar', 'semestre' => 5, 'nota' => 76, 'creditos' => 4],
            ['nombre' => 'Ingeniería de Software', 'docente' => 'Ing. Quispe', 'semestre' => 6, 'nota' => 64, 'creditos' => 5],
            ['nombre' => 'Redes de Computadoras', 'docente' => 'Lic. Choque', 'semestre' => 6, 'nota' => 49, 'creditos' => 4],
            ['nombre' => 'Desarrollo Web', 'docente' => 'Ing. Flores', 'semestre' => 6, 'nota' => 91, 'creditos' => 5],
        ];

        foreach ($materias as $materia) {
            Materia::create($materia);
        }
    }
}
