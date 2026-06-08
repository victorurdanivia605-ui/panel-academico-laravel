@extends('layouts.app')

@section('titulo', 'Requisitos EF4 | Panel Académico')

@section('contenido')
<h1>Requisitos EF4 integrados</h1>
<p class="texto-secundario">Esta página resume los elementos implementados en el proyecto para facilitar la defensa.</p>

<div class="grid-tarjetas">
    @foreach($requisitos as $requisito)
        <article class="tarjeta requisito">
            <span class="check">✓</span>
            <p>{{ $requisito }}</p>
        </article>
    @endforeach
</div>

<div class="tarjeta">
    <h2>Archivos principales para explicar</h2>
    <ul>
        <li><strong>routes/web.php:</strong> define las rutas de navegación.</li>
        <li><strong>PanelController.php:</strong> envía datos dinámicos a las vistas.</li>
        <li><strong>ContactoController.php:</strong> valida y procesa el formulario POST.</li>
        <li><strong>PerfilEstudiante.php:</strong> clase propia con POO.</li>
        <li><strong>Materia.php:</strong> modelo Eloquent para la tabla materias.</li>
        <li><strong>resources/views:</strong> páginas Blade del sistema.</li>
        <li><strong>public/css/estilos.css:</strong> estilos propios externos.</li>
    </ul>
</div>
@endsection
