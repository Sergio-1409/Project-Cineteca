@extends('layout.base')

@section('titulo', $promocion->nombre)

@section('contenido')
    <section class="max-w-4xl mx-auto px-4 py-10 text-white">
        <h1 class="text-4xl font-extrabold text-pink-400 mb-6">{{ $promocion->nombre }}</h1>
        <img src="{{ $promocion->imagen }}" alt="{{ $promocion->nombre }}" class="w-full h-64 object-cover rounded-lg mb-6">
        <p class="text-gray-300 mb-4">{{ $promocion->descripcion }}</p>
        <p class="text-pink-400 font-semibold mb-4">Descuento: {{ $promocion->descuento }}%</p>
        <p class="text-gray-400 mb-2">
            Vigencia:
            {{ \Carbon\Carbon::parse($promocion->fecha_inicio)->format('d/m/Y') }}
            al
            {{ \Carbon\Carbon::parse($promocion->fecha_fin)->format('d/m/Y') }}
        </p>

        <a href="{{ route('promociones.mostrar') }}"
            class="inline-block mt-6 bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-full">
            ← Volver a promociones
        </a>

        <form action="{{ route('cart.addCombo', $promocion->id) }}" method="POST" class="mt-6 max-w-xs">
            @csrf
            <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-6 rounded-full shadow transition">
                Agregar al carrito
            </button>
        </form>

    </section>
@endsection
