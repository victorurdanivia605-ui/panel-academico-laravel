<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function mostrar()
    {
        return view('contacto');
    }

    public function enviar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:80'],
            'correo' => ['required', 'email', 'max:120'],
            'asunto' => ['required', 'string', 'max:100'],
            'mensaje' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        return back()
            ->with('exito', 'Mensaje recibido correctamente. Esta es una simulación de envío.')
            ->withInput($datos);
    }
}
