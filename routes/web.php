<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ContactoController;

Route::get('/', [PanelController::class, 'inicio'])->name('inicio');
Route::get('/perfil', [PanelController::class, 'perfil'])->name('perfil');
Route::get('/materias', [PanelController::class, 'materias'])->name('materias');
Route::get('/proyectos', [PanelController::class, 'proyectos'])->name('proyectos');
Route::get('/requisitos-ef4', [PanelController::class, 'requisitos'])->name('requisitos');
Route::get('/contacto', [ContactoController::class, 'mostrar'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'enviar'])->name('contacto.enviar');
