@extends('layouts.app')

@section('titulo', 'Perfil | Panel Académico')

@section('contenido')
<h1>Perfil del estudiante</h1>

<div class="tarjeta">
    <h2>Datos generales</h2>
    <p><strong>Nombre:</strong> Victor Urdanivia</p>
    <p><strong>Carrera:</strong> Ingeniería de Sistemas</p>
    <p><strong>Objetivo:</strong> practicar Laravel creando una aplicación organizada con MVC.</p>
</div>

<div class="tarjeta">
    <h2>Habilidades usadas en este proyecto</h2>
    <div class="chips">
        @foreach($habilidades as $habilidad)
            <span>{{ $habilidad }}</span>
        @endforeach
    </div>
</div>
@endsection
