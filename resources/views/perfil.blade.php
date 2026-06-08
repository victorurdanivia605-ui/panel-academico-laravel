@extends('layouts.app')

@section('titulo', 'Perfil | Panel Académico')

@section('contenido')
<h1>Perfil del estudiante</h1>

<div class="tarjeta">
    <h2>Datos generales</h2>
    <p><strong>Nombre:</strong> {{ $perfil->getNombre() }}</p>
    <p><strong>Carrera:</strong> {{ $perfil->getCarrera() }}</p>
    <p><strong>Motivación:</strong> {{ $perfil->getMotivacion() }}</p>
    <p><strong>Resumen:</strong> {{ $perfil->resumen() }}</p>
</div>

<div class="tarjeta">
    <h2>Habilidades usadas en este proyecto</h2>
    <p class="texto-secundario">Total de habilidades registradas: {{ $perfil->cantidadHabilidades() }}</p>
    <div class="chips">
        @foreach($perfil->getHabilidades() as $habilidad)
            <span>{{ $habilidad }}</span>
        @endforeach
    </div>
</div>
@endsection
