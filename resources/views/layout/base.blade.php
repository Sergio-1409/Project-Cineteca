<!DOCTYPE html>
<html lang="es" class="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>@yield('titulo', 'Cineteca')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Flowbite CSS -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

    <!-- Font Awesome (iconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Ícono del sitio -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
</head>


<body class="bg-gray-900 text-gray-200">
    <nav class="bg-gray-900 shadow-md">
        <div class="max-w-screen-xl mx-auto flex items-center justify-between px-4 py-3 relative">

            {{-- 🧭 Lado izquierdo del menú sin separación innecesaria --}}
            <div class="flex items-center gap-4 text-sm md:text-base text-gray-300">
                <a href="/Cineteca" class="hover:text-pink-400 whitespace-nowrap">Inicio</a>
                <a href="/Dulceria" class="hover:text-pink-400 whitespace-nowrap">Dulcería</a>
                <a href="/Productos" class="hover:text-pink-400 whitespace-nowrap">Productos</a>
                @auth('cliente')
                    <a href="/Promociones" class="hover:text-pink-400 whitespace-nowrap">Promociones</a>
                    <a href="/Combos" class="hover:text-pink-400 whitespace-nowrap">Combos</a>
                @endauth
                <a href="/Contacto" class="hover:text-pink-400 whitespace-nowrap">Contacto</a>
            </div>

            {{-- 🎬 Logo centrado absolutamente --}}
            <div class="absolute left-1/2 transform -translate-x-1/2">
                <a href="/Cineteca" class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Cineteca" class="h-12" />
                </a>
            </div>
            {{-- 🛒 Lado derecho --}}
            <div class="flex items-center gap-4 text-gray-300">
                @auth('cliente')
                    {{-- Carrito --}}
                    <button onclick="location.href='{{ route('cart.index') }}'" class="relative hover:text-pink-400"
                        title="Carrito de compras">
                        <i class="fas fa-shopping-cart text-xl"></i>

                        @if ($totalCantidad > 0)
                            <span
                                class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full text-xs w-5 h-5 flex items-center justify-center font-bold">
                                {{ $totalCantidad }}
                            </span>
                        @endif
                    </button>

                    {{-- Perfil --}}
                    <button onclick="location.href='{{ route('Perfil.show', auth('cliente')->user()->id_cliente) }}'"
                        class="hover:text-pink-400" title="Perfil de usuario">
                        <i class="fas fa-user-circle text-xl"></i>
                    </button>


                    {{-- Cerrar sesión --}}
                    <form method="GET" action="/Logout" class="inline">
                        <button type="submit" class="hover:text-pink-400" title="Cerrar sesión">
                            <i class="fas fa-sign-out-alt text-xl"></i>
                        </button>
                    </form>
                @endauth

                @guest('cliente')
                    <button onclick="location.href='/Login'" class="hover:text-pink-400" title="Iniciar sesión">
                        <i class="fas fa-user-circle text-xl"></i>
                    </button>
                @endguest
            </div>

        </div>
    </nav>

    <!-- Contenido dinámico -->
    <main class="max-w-screen-xl mx-auto p-4 flex-grow bg-gray-900 text-white">

        {{-- MENSAJE DE BIENVENIDA --}}
        @if (session('Bienvenida'))
            <div class="max-w-screen-xl mx-auto p-4 mb-4 rounded bg-green-600 text-white text-center font-semibold">
                {{ session('Bienvenida') }}
            </div>
        @endif

        {{-- PRODUCTO AGREGADO --}}
        @if (session('success'))
            <div id="alerta-exito"
                class="bg-green-500 text-white px-6 py-3 rounded-md shadow-md mb-6 max-w-xl mx-auto text-center font-semibold animate-fadeInDown"
                role="alert">
                {{ session('success') }}
            </div>

            <script>
                // Oculta la alerta después de 3 segundos
                setTimeout(() => {
                    const alerta = document.getElementById('alerta-exito');
                    if (alerta) {
                        alerta.style.transition = 'opacity 0.5s ease';
                        alerta.style.opacity = '0';
                        setTimeout(() => alerta.remove(), 500);
                    }
                }, 3000);
            </script>
        @endif

        <style>
            @keyframes fadeInDown {
                0% {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fadeInDown {
                animation: fadeInDown 0.5s ease forwards;
            }
        </style>

        {{-- SESSION ERROR --}}
        @if (session('error'))
            <div class="max-w-screen-xl mx-auto p-4 mb-4 rounded bg-red-600 text-white text-center font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @yield('contenido')
    </main>

    {{-- Footer --}}
    <footer class="text-white text-center py-4 text-sm mt-6">
        <div class="max-w-xl mx-auto space-y-1">

            <!-- Logo y dirección -->
            <div>
                <img src="{{ asset('images/footer.png') }}" alt="Logo FICG" class="mx-auto w-72 mb-4">
                <p class="font-bold text-lg">CINETECA</p>
                <p>Av. Periférico. Nte. Manuel Gómez Morin 1695, Rinconada de Las Azaleas, Belenes Nte., C.P. 45158,
                    Zapopan, Jalisco</p>
            </div>

            <!-- Legales -->
            <div class="flex flex-wrap justify-center gap-2 text-sm text-white/80">
                <a href="#" class="hover:underline">Aviso de privacidad</a>
                <span>/</span>
                <a href="#" class="hover:underline">Términos y condiciones</a>
                <span>/</span>
                <a href="#" class="hover:underline">Contraloría Social</a>
                <span>/</span>
                <a href="#" class="hover:underline">Transparencia</a>
            </div>

            <!-- Derechos -->
            <div class="text-white/70 font-semibold text-xs">
                Todos los derechos reservados © PFICG | Patronato del Festival Internacional de Cine en Guadalajara |
                Marca registrada.
            </div>
        </div>
    </footer>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

</body>


</html>
