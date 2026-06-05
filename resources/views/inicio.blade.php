@extends('layouts.app')

@section('titulo', 'Inicio | Panel Académico')

@section('contenido')
<section class="hero">
    <div>
        <p class="etiqueta">Proyecto Laravel</p>
        <h1>Panel académico personal</h1>
        <p>Una aplicación sencilla para mostrar información del estudiante, materias, proyectos y un formulario de contacto.</p>
        <a class="boton" href="{{ route('materias') }}">Ver materias</a>
    </div>
</section>

<section class="grid-estadisticas">
    <article>
        <span>{{ $estadisticas['materias'] }}</span>
        <p>Materias registradas</p>
    </article>
    <article>
        <span>{{ $estadisticas['aprobadas'] }}</span>
        <p>Materias aprobadas</p>
    </article>
    <article>
        <span>{{ $estadisticas['promedio'] }}</span>
        <p>Promedio general</p>
    </article>
</section>
@endsection
