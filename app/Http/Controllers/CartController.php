<?php

namespace App\Http\Controllers;

use App\Models\Combo;
use Illuminate\Http\Request;
use App\Models\Producto;

class CartController extends Controller
{
    // Mostrar carrito
    public function cart()
    {
        $cart = session()->get('cart', []);
        $total = $this->getTotal($cart);

        return view('carrito.carrito', compact('cart', 'total'));
    }

    // Agregar producto al carrito
    public function add(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['cantidad']++;
        } else {
            $cart[$id] = [
                'nombre'  => $producto->nombre,
                'precio'  => $producto->precio,
                'imagen'  => $producto->imagen,
                'cantidad' => 1
            ];
        }

        session()->put('cart', $cart);

        // 🔹 Volver a la misma página y mostrar mensaje
        return redirect()->back()->with('success', 'Producto agregado al carrito');
    }

    // Actualizar cantidad
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['cantidad'] = (int) $request->cantidad;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cantidad actualizada');
    }

    // Eliminar producto
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Producto eliminado');
    }

    // Calcular total
    private function getTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return $total;
    }

    // Simular pago
    public function checkout()
    {
        // Aquí podrías integrar PayPal o Stripe
        return view('checkout');
    }


    // Agregar combo
    public function addCombo(Request $request, $id)
    {
        $combo = Combo::findOrFail($id);  // Asumo que tienes modelo Combo

        $cart = session()->get('cart', []);

        // Usamos 'combo_' prefix para diferenciar combos de productos
        $comboKey = 'combo_' . $id;

        if (isset($cart[$comboKey])) {
            $cart[$comboKey]['cantidad']++;
        } else {
            $cart[$comboKey] = [
                'nombre'   => $combo->nombre,
                'precio'   => $combo->precio,
                'imagen'   => $combo->imagen,
                'cantidad' => 1,
                'tipo'     => 'combo'  // Opcional para distinguir
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Combo agregado al carrito');
    }
}
