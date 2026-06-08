<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Panel Académico')</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
<header class="barra-superior">
    <div class="marca">Panel Académico</div>
    <nav>
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('perfil') }}">Perfil</a>
        <a href="{{ route('materias') }}">Materias</a>
        <a href="{{ route('proyectos') }}">Proyectos</a>
        <a href="{{ route('requisitos') }}">EF4</a>
        <a href="{{ route('contacto') }}">Contacto</a>
    </nav>
</header>

<main class="contenedor">
    @yield('contenido')
</main>

<footer class="pie">
    <p>Proyecto académico con Laravel, Blade, PHP POO, rutas, controladores, base de datos y CSS externo.</p>
</footer>
</body>
</html>
