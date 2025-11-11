<?php

namespace App\Http\Controllers;

use App\Models\Promocion;
use Carbon\Carbon;

class PromocionController extends Controller
{
    public function mostrar()
    {
        $hoy = Carbon::today();

        $promociones = Promocion::where('estado', 'Disponible')
            ->whereDate('fecha_inicio', '<=', $hoy)
            ->whereDate('fecha_fin', '>=', $hoy)
            ->get();

        return view('promociones.promociones', compact('promociones'));
    }

    public function show($id)
    {
        $promocion = Promocion::findOrFail($id);

        return view('promociones.show', compact('promocion'));
    }
}
