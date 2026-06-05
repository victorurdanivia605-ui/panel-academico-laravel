<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $fillable = [
        'nombre',
        'docente',
        'semestre',
        'nota',
        'creditos',
    ];

    public function estaAprobada(): bool
    {
        return $this->nota >= 51;
    }

    public function estado(): string
    {
        return $this->estaAprobada() ? 'Aprobada' : 'Pendiente';
    }

    public function claseEstado(): string
    {
        return $this->estaAprobada() ? 'estado-aprobado' : 'estado-pendiente';
    }
}
