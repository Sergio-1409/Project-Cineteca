@extends('layout.base')

@section('titulo', 'Carrito de Compras')

@section('contenido')
<div class="max-w-6xl mx-auto py-10 text-white">
    <h1 class="text-4xl font-extrabold text-pink-400 mb-8 flex items-center gap-3">
        <i class="fas fa-shopping-cart"></i> Carrito de Compras
    </h1>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="overflow-x-auto">
            <table class="table-auto w-full border border-gray-700 text-center">
                <thead class="bg-gray-800 text-yellow-400">
                    <tr>
                        <th class="px-4 py-2">Producto</th>
                        <th class="px-4 py-2">Cantidad</th>
                        <th class="px-4 py-2">Precio</th>
                        <th class="px-4 py-2">Subtotal</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session('cart') as $id => $item)
                        <tr class="border-b border-gray-700">
                            <td class="px-4 py-2">{{ $item['nombre'] }}</td>
                            <td class="px-4 py-2">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex justify-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" class="w-16 text-black rounded px-2">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-2">${{ number_format($item['precio'], 2) }}</td>
                            <td class="px-4 py-2">${{ number_format($item['precio'] * $item['cantidad'], 2) }}</td>
                            <td class="px-4 py-2">
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-between items-center">
            <h2 class="text-2xl font-bold">
                Total: ${{ number_format(collect(session('cart'))->sum(fn($item) => $item['precio'] * $item['cantidad']), 2) }}
            </h2>
            <a href="{{ route('checkout') }}" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded font-bold">
                Finalizar Compra
            </a>
        </div>
    @else
        <p class="text-gray-400 text-lg">Tu carrito está vacío.</p>
    @endif
</div>
@endsection
