<?php

namespace App\Http\Controllers;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClienteAuthController extends Controller
{
    //
    public function login()
    {
        return view('/acceso/usuarios');
    }
      public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'correo' => ['required'],
            'contraseña' => ['required'],
        ]);

    $cliente = Cliente::where('correo',$request->correo)->first();
    if (!$cliente){
        return redirect()->back()->with('error','Correo no encontrado');
    }
    if (!Hash::check($request->contraseña,$cliente->contraseña)){
        return redirect()->back()->with('error','Contraseña Incorrecta');
    }
    if ($cliente->estado!='Activo'){
        return redirect()->back()->with('error','Cliente Inactivo');
    }
    Auth::guard('cliente')->login($cliente);
    $request->session()->regenerate();

    session()->flash('Bienvenida', '¡Bienvenido, ' . ($cliente->nombre ?? $cliente->correo) . '!');

    return redirect()->intended('/Cineteca');
    }

    public function logout(Request $request){
        Auth::guard('cliente')->logout();
        $request->session()->invalidate();
        return redirect('/Cineteca');
    }
}
