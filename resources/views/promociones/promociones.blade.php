@extends('layout.base')

@section('titulo', 'Promociones')

@section('contenido')
    <section class="max-w-7xl mx-auto px-4 py-10">
        <h2 class="text-4xl font-extrabold text-center text-pink-400 mb-12 drop-shadow-lg animate-pulse">
            🎉 Promociones Especiales de la Dulcería
        </h2>

        @if ($promociones->isEmpty())
            <p class="text-center text-gray-400">No hay promociones activas en este momento.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
                @foreach ($promociones as $promo)
                    <a href="{{ route('promociones.show', $promo->id_promocion) }}"
                        class="group relative block bg-gray-800 rounded-2xl shadow-xl overflow-hidden transition-all duration-300 hover:shadow-[0_0_25px_rgba(255,255,255,0.6)] hover:-translate-y-2">
                        
                        {{-- Imagen --}}
                        <img src="{{ $promo->imagen }}" alt="{{ $promo->nombre }}" class="w-full h-52 object-cover brightness-90">

                        {{-- Contenido --}}
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-pink-400 mb-2">{{ $promo->nombre }}</h3>
                            <p class="text-gray-300 mb-4">{{ $promo->descripcion }}</p>
                            <p class="text-pink-400 font-semibold mb-4">Descuento: {{ $promo->descuento }}%</p>
                            <span class="inline-block bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-4 rounded-full cursor-pointer select-none">
                                Ver detalles
                            </span>
                        </div>

                        {{-- Efecto de luz --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-pink-500/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-in-out both;
        }

        .animate-fadeInUp.delay-100 {
            animation-delay: 0.1s;
        }

        .animate-fadeInUp.delay-200 {
            animation-delay: 0.2s;
        }
    </style>
@endsection
