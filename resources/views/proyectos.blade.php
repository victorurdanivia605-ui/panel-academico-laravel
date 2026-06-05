@extends('layouts.app')

@section('titulo', 'Proyectos | Panel Académico')

@section('contenido')
<h1>Proyectos prácticos</h1>

<div class="grid-tarjetas">
    @foreach($proyectos as $proyecto)
        <article class="tarjeta">
            <h2>{{ $proyecto['titulo'] }}</h2>
            <p>{{ $proyecto['descripcion'] }}</p>
            <small>{{ $proyecto['tecnologia'] }}</small>
        </article>
    @endforeach
</div>
@endsection
