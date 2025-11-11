@extends('layout.base')

@section('titulo', 'Bienvenido a la Dulcería - Cineteca')

@section('contenido')
    <section class="bg-gray-900 rounded-lg shadow-lg p-6 mb-10">
        {{-- Encabezado principal --}}
        <div class="text-center mb-8">
            <h1 class="text-5xl font-extrabold text-pink-400 mb-3 animate-pulse">🍿 Dulcería Cineteca</h1>
            <p class="text-gray-300 text-lg">Haz de tu película un momento dulce y delicioso.</p>
            <a href="/Dulceria"
                class="mt-4 inline-block bg-pink-600 hover:bg-pink-500 text-white font-semibold py-2 px-6 rounded-full transition">
                Explorar Productos
            </a>
        </div>

        <!-- Carrusel Mejorado con Texto -->
<div id="carousel" class="relative w-full max-w-screen-xl mx-auto my-8 overflow-hidden rounded-xl shadow-xl group">

   <!-- Slides -->
    <div class="relative h-56 md:h-[28rem]">
        <!-- Slide 1 -->
        <div class="carousel-item absolute inset-0 opacity-100 scale-100 transition-all duration-700 ease-in-out z-10">
            <img src="{{ asset('images/presentacion.jpg') }}" class="w-full h-full object-cover" alt="Slide 1">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <h2 class="text-white text-3xl md:text-5xl font-bold animate-fade-up">Bienvenido a la Cineteca</h2>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item absolute inset-0 opacity-0 scale-95 transition-all duration-700 ease-in-out z-0">
            <img src="{{ asset('images/cineforo.png') }}" class="w-full h-full object-cover" alt="Slide 2">
            <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center px-4">
                <h2 class="text-white text-2xl md:text-4xl font-bold animate-fade-up">Conoce nuestras salas</h2>
                <p class="text-gray-200 text-sm md:text-lg mt-2 animate-fade-up">Espacios modernos y cómodos para vivir cada función al máximo.</p>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item absolute inset-0 opacity-0 scale-95 transition-all duration-700 ease-in-out z-0">
            <img src="{{ asset('images/sala.jpg') }}" class="w-full h-full object-cover" alt="Slide 3">
            <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center px-4">
                <h2 class="text-white text-2xl md:text-4xl font-bold animate-fade-up">Disfruta cada función</h2>
                <p class="text-gray-200 text-sm md:text-lg mt-2 animate-fade-up">Cartelera actualizada, promociones y experiencias únicas.</p>
            </div>
        </div>
    </div>

    <!-- Botones -->
    <button type="button"
        class="absolute top-1/2 -translate-y-1/2 left-4 z-30 w-10 h-10 bg-black/40 hover:bg-black/70 text-white rounded-full"
        id="prevBtn">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button type="button"
        class="absolute top-1/2 -translate-y-1/2 right-4 z-30 w-10 h-10 bg-black/40 hover:bg-black/70 text-white rounded-full"
        id="nextBtn">
        <i class="fas fa-chevron-right"></i>
    </button>

    <!-- Indicadores -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
        <button class="indicator w-3 h-3 rounded-full bg-white/50 hover:bg-white" data-index="0"></button>
        <button class="indicator w-3 h-3 rounded-full bg-white/30 hover:bg-white" data-index="1"></button>
        <button class="indicator w-3 h-3 rounded-full bg-white/30 hover:bg-white" data-index="2"></button>
    </div>
</div>

<!-- Animación personalizada con Tailwind plugin o CSS si no tienes plugin -->
<style>
@keyframes fade-up {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-fade-up {
    animation: fade-up 1s ease-out both;
}
</style>

<!-- JS para funcionalidad del carrusel -->
<script>
    const slides = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.indicator');
    let current = 0;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove('opacity-0', 'scale-95', 'z-0');
                slide.classList.add('opacity-100', 'scale-100', 'z-10');
            } else {
                slide.classList.remove('opacity-100', 'scale-100', 'z-10');
                slide.classList.add('opacity-0', 'scale-95', 'z-0');
            }
        });
        indicators.forEach((dot, i) => {
            dot.classList.toggle('bg-white/50', i === index);
            dot.classList.toggle('bg-white/30', i !== index);
        });
        current = index;
    }

    document.getElementById('nextBtn').addEventListener('click', () => {
        showSlide((current + 1) % slides.length);
    });

    document.getElementById('prevBtn').addEventListener('click', () => {
        showSlide((current - 1 + slides.length) % slides.length);
    });

    indicators.forEach(dot => {
        dot.addEventListener('click', () => {
            showSlide(parseInt(dot.dataset.index));
        });
    });

    // Auto Slide (opcional)
    setInterval(() => {
        showSlide((current + 1) % slides.length);
    }, 3000);

    // Iniciar
    showSlide(0);
</script>


        {{-- Categorías destacadas --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gray-800 rounded-lg p-5 text-center hover:scale-105 transition-transform">
                <i class="fa-solid fa-candy-cane text-4xl text-pink-400 mb-3"></i>
                <h2 class="text-white text-xl font-bold">Dulces Clásicos</h2>
                <p class="text-gray-400 text-sm">Mazapanes, paletas, chocolates, gomitas y más.</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-5 text-center hover:scale-105 transition-transform">
                <i class="fa-solid fa-mug-hot text-4xl text-yellow-400 mb-3"></i>
                <h2 class="text-white text-xl font-bold">Snacks y Bebidas</h2>
                <p class="text-gray-400 text-sm">Papas, nachos, refrescos y malteadas.</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-5 text-center hover:scale-105 transition-transform">
                <i class="fa-solid fa-box text-4xl text-green-400 mb-3"></i>
                <h2 class="text-white text-xl font-bold">Combos Especiales</h2>
                <p class="text-gray-400 text-sm">Promociones ideales para compartir o ahorrar.</p>
            </div>
        </div>

        {{-- Productos desde la base de datos --}}
        {{-- <div class="mt-12">
            <h2 class="text-center text-2xl text-white font-bold mb-6">🛍️ Nuestros Productos</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($productos as $producto)
                    <div class="bg-gray-800 p-4 rounded-lg shadow hover:scale-105 transition-transform text-center">
                        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}"
                            class="h-40 w-full object-cover rounded mb-3">
                        <h3 class="text-white text-xl font-semibold">{{ $producto->nombre }}</h3>
                        <p class="text-gray-400 text-m mb-2">{{ $producto->descripcion }}</p>
                        <span class="text-pink-400 font-bold text-lg">${{ number_format($producto->precio, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div> --}}

        {{-- Sección extra: beneficios --}}
        <div class="mt-14 text-center">
            <h3 class="text-indigo-300 text-2xl font-semibold mb-4">🎉 ¿Por qué comprar en nuestra dulcería?</h3>
            <ul class="text-gray-300 space-y-2">
                <li>✔️ Productos frescos y deliciosos</li>
                <li>✔️ Ofertas cada semana</li>
                <li>✔️ Atención rápida y amable</li>
            </ul>
        </div>
    </section>

    {{-- Animación para carrusel simple --}}
    <style>
        .carousel {
            width: 300%;
            display: flex;
            animation: slide 15s infinite;
        }

        @keyframes slide {
            0% {
                transform: translateX(0);
            }

            33% {
                transform: translateX(-100%);
            }

            66% {
                transform: translateX(-200%);
            }

            100% {
                transform: translateX(0);
            }
        }
    </style>
@endsection
