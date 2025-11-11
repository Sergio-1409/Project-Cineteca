@extends('layout.base')

@section('titulo', $combo->nombre)

@section('contenido')
    <div class="max-w-4xl mx-auto py-10 text-white">

        <h1 class="text-4xl font-extrabold text-pink-400 mb-6 text-center">
            {{ $combo->nombre }}
        </h1>

        <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden p-6 flex flex-col md:flex-row items-center gap-6">

            {{-- Imagen --}}
            <img src="{{ $combo->imagen }}" alt="{{ $combo->nombre }}"
                class="w-full md:w-1/2 h-64 object-cover rounded-lg shadow-md">

            {{-- Detalles --}}
            <div class="md:w-1/2">
                <p class="text-gray-300 mb-4">{{ $combo->descripcion }}</p>
                <p class="text-pink-400 font-bold text-2xl mb-6">${{ number_format($combo->precio, 2) }}</p>

                <div class="mt-6">
                    <h3 class="text-xl font-semibold text-yellow-400 mb-3">Productos incluidos:</h3>
                    @if ($combo->productos->count() > 0)
                        <ul
                            class="list-disc list-inside text-white max-h-48 overflow-y-auto rounded border border-yellow-400 p-3 bg-gray-900">
                            @foreach ($combo->productos as $producto)
                                <li>{{ $producto->nombre }} - Precio: ${{ number_format($producto->precio, 2) }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-400">Este combo no tiene productos asociados.</p>
                    @endif
                </div>

                <form action="{{ route('cart.addCombo', $combo->id_combo) }}" method="POST" class="mt-8">
                    @csrf
                    <button type="submit"
                        class="inline-block bg-pink-500 hover:bg-pink-600 px-6 py-3 rounded font-bold text-white transition shadow-lg hover:shadow-xl w-full">
                        Agregar al carrito
                    </button>
                </form>
            </div>
        </div>

        {{-- Botón regresar a combos debajo, centrado --}}
        <div class="text-center mt-10">
            <a href="{{ route('combos.mostrar') }}"
                class="inline-block bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-full shadow transition">
                ← Volver a combos
            </a>
        </div>
    </div>
@endsection
