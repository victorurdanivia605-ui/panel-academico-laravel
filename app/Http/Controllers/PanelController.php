<?php

namespace App\Http\Controllers;

use App\Models\Materia;

class PanelController extends Controller
{
    public function inicio()
    {
        $estadisticas = [
            'materias' => Materia::count(),
            'aprobadas' => Materia::where('nota', '>=', 51)->count(),
            'promedio' => round(Materia::avg('nota') ?? 0, 2),
        ];

        return view('inicio', compact('estadisticas'));
    }

    public function perfil()
    {
        $habilidades = ['Laravel', 'PHP', 'Blade', 'Base de datos', 'Git'];
        return view('perfil', compact('habilidades'));
    }

    public function materias()
    {
        $materias = Materia::orderBy('semestre')->orderBy('nombre')->get();
        return view('materias', compact('materias'));
    }

    public function proyectos()
    {
        $proyectos = [
            [
                'titulo' => 'Sistema de notas',
                'descripcion' => 'Aplicación simple para calcular promedios y estados académicos.',
                'tecnologia' => 'PHP y Laravel',
            ],
            [
                'titulo' => 'Catálogo de materias',
                'descripcion' => 'Listado dinámico conectado a base de datos usando Eloquent.',
                'tecnologia' => 'Laravel + SQLite',
            ],
            [
                'titulo' => 'Formulario de contacto',
                'descripcion' => 'Formulario con validación de campos y mensajes de confirmación.',
                'tecnologia' => 'Blade + Request Validation',
            ],
        ];

        return view('proyectos', compact('proyectos'));
    }
}
