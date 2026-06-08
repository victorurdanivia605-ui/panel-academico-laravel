@extends('layouts.app')

@section('titulo', 'Inicio | Panel Académico')

@section('contenido')
<section class="hero">
    <div>
        <p class="etiqueta">Proyecto Laravel - EF4</p>
        <h1>Panel académico personal</h1>
        <p>Aplicación web funcional para presentar información del estudiante, materias, proyectos, datos dinámicos y un formulario de contacto validado.</p>
        <div class="acciones">
            <a class="boton" href="{{ route('materias') }}">Ver materias</a>
            <a class="boton boton-secundario" href="{{ route('requisitos') }}">Ver requisitos EF4</a>
        </div>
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

<section class="tarjeta">
    <h2>Presentación del proyecto</h2>
    <div class="grid-tarjetas">
        @foreach($presentacion as $item)
            <article class="mini-card">
                <h3>{{ $item['titulo'] }}</h3>
                <p>{{ $item['texto'] }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
