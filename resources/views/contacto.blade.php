@extends('layouts.app')

@section('titulo', 'Contacto | Panel Académico')

@section('contenido')
<h1>Contacto</h1>
<p class="texto-secundario">Formulario con validación. No envía correo real, solo simula el registro del mensaje.</p>

@if(session('exito'))
    <div class="alerta-exito">{{ session('exito') }}</div>
@endif

@if($errors->any())
    <div class="alerta-error">
        <strong>Revisa los campos:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="formulario" method="POST" action="{{ route('contacto.enviar') }}">
    @csrf

    <label for="nombre">Nombre</label>
    <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Escribe tu nombre">

    <label for="correo">Correo</label>
    <input id="correo" type="email" name="correo" value="{{ old('correo') }}" placeholder="ejemplo@correo.com">

    <label for="asunto">Asunto</label>
    <input id="asunto" type="text" name="asunto" value="{{ old('asunto') }}" placeholder="Motivo del mensaje">

    <label for="mensaje">Mensaje</label>
    <textarea id="mensaje" name="mensaje" rows="5" placeholder="Escribe tu mensaje">{{ old('mensaje') }}</textarea>

    <button type="submit">Enviar mensaje</button>
</form>
@endsection
