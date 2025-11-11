@extends('layout.base')

@section('titulo', 'Productos')

@section('contenido')
    <div class="p-6 max-w-7xl mx-auto text-white">

        {{-- 🏆 Encabezado extravagante --}}
        <div class="text-center mb-12">
            <h1 class="text-5xl font-extrabold text-pink-400 drop-shadow-lg animate-bounce">🍭 ¡Bienvenido a la Dulcería!
            </h1>
            <p class="text-gray-300 mt-4 text-lg">Elige tus snacks, dulces y combos favoritos para disfrutar tu película al
                máximo.</p>
        </div>

        {{-- BEBIDAS --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold mb-6 flex items-center gap-3 text-yellow-400"><i class="fas fa-cocktail"></i>
                Bebidas</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">
                @foreach ($bebidas as $p)
                    <div
                        class="bg-gray-800 rounded-xl shadow-lg p-4 text-center transform hover:scale-105 transition duration-300 animate-fadeInUp">
                        <img src="{{ $p->imagen }}" alt="{{ $p->nombre }}"
                            class="rounded-lg h-44 w-full object-cover mb-4">
                        <h3 class="text-lg font-bold">{{ $p->nombre }}</h3>
                        <p class="text-yellow-300 font-semibold mb-3">${{ number_format($p->precio, 2) }}</p>
                        <form action="{{ route('cart.add', $p->id_producto) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-2 px-4 rounded-full w-full flex items-center justify-center gap-2">
                                <i class="fas fa-cart-plus"></i> Agregar
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- SNACKS --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold mb-6 flex items-center gap-3 text-green-400"><i
                    class="fa-solid fa-cookie-bite"></i> Snacks</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">
                @foreach ($snacks as $p)
                    <div
                        class="bg-gray-800 rounded-xl shadow-lg p-4 text-center transform hover:scale-105 transition duration-300 animate-fadeInUp">
                        <img src="{{ $p->imagen }}" alt="{{ $p->nombre }}"
                            class="rounded-lg h-44 w-full object-cover mb-4">
                        <h3 class="text-lg font-bold">{{ $p->nombre }}</h3>
                        <p class="text-yellow-300 font-semibold mb-3">${{ number_format($p->precio, 2) }}</p>
                        <form action="{{ route('cart.add', $p->id_producto) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-2 px-4 rounded-full w-full flex items-center justify-center gap-2">
                                <i class="fas fa-cart-plus"></i> Agregar
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ALCOHOL --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold mb-6 flex items-center gap-3 text-red-400"><i
                    class="fa-solid fa-beer-mug-empty"></i> Alcohol</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-8">
                @foreach ($alcohol as $p)
                    <div
                        class="bg-gray-800 rounded-xl shadow-lg p-4 text-center transform hover:scale-105 transition duration-300 animate-fadeInUp">
                        <img src="{{ $p->imagen }}" alt="{{ $p->nombre }}"
                            class="rounded-lg h-44 w-full object-cover mb-4">
                        <h3 class="text-lg font-bold">{{ $p->nombre }}</h3>
                        <p class="text-yellow-300 font-semibold mb-3">${{ number_format($p->precio, 2) }}</p>
                        <form action="{{ route('cart.add', $p->id_producto) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-2 px-4 rounded-full w-full flex items-center justify-center gap-2">
                                <i class="fas fa-cart-plus"></i> Agregar
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>



    </div>

    {{-- 🔮 Animación para productos (puedes agregar más si quieres) --}}
    <style>
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-in-out;
        }
    </style>
@endsection
