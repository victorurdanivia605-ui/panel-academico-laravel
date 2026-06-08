<?php

namespace App\Classes;

class PerfilEstudiante
{
    private string $nombre;
    private string $carrera;
    private string $motivacion;
    private array $habilidades;

    public function __construct(string $nombre, string $carrera, string $motivacion, array $habilidades)
    {
        $this->nombre = $nombre;
        $this->carrera = $carrera;
        $this->motivacion = $motivacion;
        $this->habilidades = $habilidades;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getCarrera(): string
    {
        return $this->carrera;
    }

    public function setCarrera(string $carrera): void
    {
        $this->carrera = $carrera;
    }

    public function getMotivacion(): string
    {
        return $this->motivacion;
    }

    public function setMotivacion(string $motivacion): void
    {
        $this->motivacion = $motivacion;
    }

    public function getHabilidades(): array
    {
        return $this->habilidades;
    }

    public function setHabilidades(array $habilidades): void
    {
        $this->habilidades = $habilidades;
    }

    public function resumen(): string
    {
        return $this->nombre . ' estudia ' . $this->carrera . ' y desarrolla este panel para practicar Laravel, PHP orientado a objetos y Git.';
    }

    public function cantidadHabilidades(): int
    {
        return count($this->habilidades);
    }
}
