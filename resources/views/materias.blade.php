@extends('layouts.app')

@section('titulo', 'Materias | Panel Académico')

@section('contenido')
<h1>Materias registradas</h1>
<p class="texto-secundario">Estos datos vienen desde la tabla <strong>materias</strong> usando el modelo Eloquent.</p>

<div class="tabla-contenedor">
    <table>
        <thead>
            <tr>
                <th>Materia</th>
                <th>Docente</th>
                <th>Semestre</th>
                <th>Créditos</th>
                <th>Nota</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materias as $materia)
                <tr>
                    <td>{{ $materia->nombre }}</td>
                    <td>{{ $materia->docente }}</td>
                    <td>{{ $materia->semestre }}</td>
                    <td>{{ $materia->creditos }}</td>
                    <td>{{ $materia->nota }}</td>
                    <td><span class="estado {{ $materia->claseEstado() }}">{{ $materia->estado() }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay materias registradas. Ejecuta las migraciones y seeders.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
