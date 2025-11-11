<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    //
    function formulario()
    {
        return view('/acceso/usuarios');
    }

    function insertar(Request $req)
    {
        $validated = $req->validate([
        'nombre' => 'required|string|max:255',
        'apellidos' => 'required|string|max:255',
        'correo' => 'required|email|unique:clientes,correo',
        'contraseña' => 'required|string|min:6',
        'telefono' => 'required|string|size:10',
        'direccion' => 'required|string',
        'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

        // dd($req->all());
        $clien = new Cliente();
       $clien->nombre = $validated['nombre'];
    $clien->apellidos = $validated['apellidos'];
    $clien->correo = $validated['correo'];
    $clien->contraseña = Hash::make($validated['contraseña']);
    $clien->telefono = $validated['telefono'];
    $clien->direccion = $validated['direccion'];
    $clien->estado = 'Activo';

        $clien -> save();

        if ($req->hasfile('imagen')){
            $img = $req->imagen;
            $extencion = $img->extension();
            $nombre = 'clientes' . $clien->id_cliente . '.' . $extencion;
            $ruta = $img->storeAs('imagenes/clientes', $nombre, 'public');
            $clien->imagen = asset('storage/' . $ruta);
            $clien->save();
        }
        return redirect('/Registro')->with('success', 'Registro exitoso');
    }
}
