@extends('layout.base')

@section('titulo', 'Combos')

@section('contenido')
    <div class="max-w-7xl mx-auto py-10 text-white">

        <h1 class="text-4xl font-extrabold text-pink-400 mb-8 text-center">
            🍿 Combos de la Cineteca
        </h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($combos as $combo)
                <a href="{{ route('combos.show', ['id' => $combo->id_combo]) }}"
                    class="group relative block bg-gray-800 rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-[0_0_25px_rgba(255,255,255,0.6)] hover:-translate-y-2">
                    {{-- Imagen --}}
                    <img src="{{ $combo->imagen }}" alt="{{ $combo->nombre }}" class="w-full h-48 object-cover">

                    {{-- Contenido --}}
                    <div class="p-5">
                        <h2 class="text-xl font-bold text-yellow-300">{{ $combo->nombre }}</h2>
                        <p class="text-gray-300 mt-2">{{ $combo->descripcion }}</p>
                        <p class="text-pink-400 font-bold mt-4">${{ number_format($combo->precio, 2) }}</p>
                    </div>

                    {{-- Efecto de luz --}}
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-pink-500/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500">
                    </div>
                </a>
            @endforeach
    </div>


    </div>
@endsection
