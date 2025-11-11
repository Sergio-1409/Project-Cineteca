<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mensaje;

class ContactoController extends Controller
{
    public function mostrar()
    {
        return view('/contacto/contacto'); // El nombre de tu vista contacto.blade.php
    }

    public function enviar(Request $request)
    {
        // Validar datos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'tipo_comentario' => 'required|in:Queja,Sugerencia,Informacion,Comentario,Felicitacion,¿Problemas con tu compra?',
            'mensaje' => 'required|string|max:255',
        ]);

        // Crear y guardar el mensaje
        Mensaje::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'tipo_comentario' => $request->tipo_comentario,
            'mensaje' => $request->mensaje,
        ]);

        // Redireccionar con mensaje de éxito
        return redirect()->back()->with('success', 'Mensaje enviado correctamente. ¡Gracias por contactarnos!');
    }
}
