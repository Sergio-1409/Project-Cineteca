<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use Illuminate\Http\Request;

class ComboController extends Controller
{
    //
    public function mostrar()
    {
        $combos = Combo::all(); // Trae todos los combos
        return view('combos.combos', compact('combos'));
    }

    public function show($id)
    {
        $combo = Combo::findOrFail($id);
        return view('combos.show', compact('combo'));
    }
}
