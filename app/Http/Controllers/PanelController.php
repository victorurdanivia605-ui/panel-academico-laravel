<?php

namespace App\Http\Controllers;

use App\Classes\PerfilEstudiante;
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

        $presentacion = [
            [
                'titulo' => '1. Presentación',
                'texto' => 'El panel muestra información personal y académica del estudiante.'
            ],
            [
                'titulo' => '2. Organización',
                'texto' => 'La aplicación está separada en rutas, controladores, vistas Blade y modelo.'
            ],
            [
                'titulo' => '3. Datos dinámicos',
                'texto' => 'Las materias se leen desde base de datos y los proyectos desde arrays PHP.'
            ],
            [
                'titulo' => '4. Formulario',
                'texto' => 'La sección contacto procesa datos con método POST y validación.'
            ],
            [
                'titulo' => '5. Resultado',
                'texto' => 'El proyecto integra Laravel, PHP POO, Blade, CSS externo y Git.'
            ],
        ];

        return view('inicio', compact('estadisticas', 'presentacion'));
    }

    public function perfil()
    {
        $perfil = new PerfilEstudiante(
            'Victor Urdanivia',
            'Ingeniería de Sistemas',
            'Practicar el desarrollo de aplicaciones web funcionales usando Laravel, PHP orientado a objetos, Blade, base de datos y Git.',
            ['Laravel', 'PHP', 'POO', 'Blade', 'Base de datos', 'Git', 'CSS', 'Validación de formularios']
        );

        return view('perfil', compact('perfil'));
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
            [
                'titulo' => 'Clase PerfilEstudiante',
                'descripcion' => 'Clase propia con constructor, atributos privados, getters, setters y métodos de negocio.',
                'tecnologia' => 'PHP POO',
            ],
        ];

        return view('proyectos', compact('proyectos'));
    }

    public function requisitos()
    {
        $requisitos = [
            'Mínimo 4 páginas con navegación funcional',
            'Framework Laravel',
            'Plantilla base compartida con Blade',
            'Clase propia con constructor, atributos privados, getters, setters y métodos',
            'Formulario POST con validación',
            'Datos dinámicos desde base de datos y arrays PHP',
            'Página personal del estudiante',
            'CSS externo propio',
            'Repositorio GitHub con commits descriptivos',
        ];

        return view('requisitos', compact('requisitos'));
    }
}
