<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    //
        public function producto()
    {
        $bebidas = Producto::where('categoria', 'bebidas')->get();
        $snacks = Producto::where('categoria', 'snacks')->get();
        $alcohol = Producto::where('categoria', 'alcohol')->get();

        return view('productos.productos', compact('bebidas', 'snacks', 'alcohol'));
    }
}
