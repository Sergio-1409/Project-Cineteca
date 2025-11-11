<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class PerfilController extends Controller
{
    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('Perfil.perfil', compact('cliente'));
    }

    public function update(Request $req, $id)
    {
        $clien = Cliente::findOrFail($id);

        // Campos básicos
        $clien->nombre = $req->nombre;
        $clien->apellidos = $req->apellidos;
        $clien->correo = $req->correo;
        $clien->telefono = $req->telefono;
        $clien->direccion = $req->direccion;

        // Contraseña (opcional)
        if ($req->filled('contraseña')) {
            $clien->contraseña = bcrypt($req->contraseña);
        }

        // Imagen (opcional)
        if ($req->hasFile('imagen')) {
            $img = $req->imagen;
            $extencion = $img->extension();
            $nombre = 'clientes' . $clien->id_cliente . '.' . $extencion;
            $ruta = $img->storeAs('imagenes/clientes', $nombre, 'public');
            $clien->imagen = asset('storage/' . $ruta);
        }

        $clien->save();

        return redirect()->route('Perfil.show', $id)
            ->with('success', 'Perfil actualizado correctamente');
    }
}
