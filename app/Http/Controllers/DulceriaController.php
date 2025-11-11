<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class DulceriaController extends Controller
{
    //
    public function dulceria()
    {
        $dulces  = Producto::where('categoria', 'dulces')->get();
        $helados = Producto::where('categoria', 'helados')->get();
        $postres = Producto::where('categoria', 'postres')->get();

        return view('dulceria.dulceria', compact('dulces', 'helados', 'postres'));
    }
}
