@extends('layout.base')

@section('titulo', 'Acceso de Usuario')

@section('contenido')
    <div x-data="{ tab: 'login' }" class="flex justify-center items-center min-h-screen bg-gray-900 p-4">
        <div class="bg-black dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">

            <!-- Tabs -->
            <div class="flex justify-around mb-6" role="tablist" aria-label="Acceso de usuario">
                <button role="tab" type="button" :aria-selected="tab === 'login'"
                    :class="tab === 'login' ? 'border-blue-400 text-blue-400' : 'border-transparent text-gray-400'"
                    class="w-1/2 py-2 text-center font-bold border-b-2 transition focus:outline-none focus:ring-2 focus:ring-blue-400"
                    @click="tab = 'login'">
                    Iniciar sesión
                </button>
                <button role="tab" type="button" :aria-selected="tab === 'register'"
                    :class="tab === 'register' ? 'border-green-400 text-green-400' : 'border-transparent text-gray-400'"
                    class="w-1/2 py-2 text-center font-bold border-b-2 transition focus:outline-none focus:ring-2 focus:ring-green-400"
                    @click="tab = 'register'">
                    Registrarse
                </button>
            </div>

            <!-- Formulario de inicio de sesión -->
            <div x-show="tab === 'login'" x-transition>
                @if (session('error'))
                    <div class="bg-red-600 text-white p-2 mb-4 rounded text-center">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="/Auth" method="POST" class="space-y-4" novalidate>
                    @csrf
                    <div>
                        <label for="correo" class="block text-sm font-medium text-gray-300">Correo electrónico</label>
                        <input id="correo" type="email" name="correo" required
                            class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            autocomplete="email" placeholder="correo@ejemplo.com" />
                    </div>
                    <div x-data="{ show: false }">
    <label for="contraseña" class="block text-sm font-medium text-gray-300">Contraseña</label>
    <div class="relative">
        <input :type="show ? 'text' : 'password'" id="contraseña" name="contraseña" required
            class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-400"
            autocomplete="current-password" placeholder="********" />

        <button type="button" @click="show = !show"
            class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-200 focus:outline-none"
            tabindex="-1" aria-label="Mostrar u ocultar contraseña">
            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.943-9.543-7a9.956 9.956 0 012.215-3.293m3.846-2.368A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.953 9.953 0 01-1.249 2.592M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 3l18 18" />
            </svg>
        </button>
    </div>
</div>

                    <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-400">
                        Iniciar sesión
                    </button>
                </form>
            </div>

            <!-- Formulario de registro (adaptado a tabla clientes) -->
<div x-show="tab === 'register'" x-transition>
    <form action="{{ url('/Registrar_cliente') }}" method="POST" enctype="multipart/form-data"
        class="space-y-4" novalidate>
        @csrf

        <!-- Nombre -->
        <div>
            <label for="nombre" class="block text-sm font-medium text-gray-300">Nombre</label>
            <input id="nombre" name="nombre" type="text" required
                class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-400"
                placeholder="Nombre(s)" 
                oninvalid="this.setCustomValidity('Por favor, ingresa tu nombre')"
                oninput="this.setCustomValidity('')" />
        </div>

        <!-- Apellidos -->
        <div>
            <label for="apellidos" class="block text-sm font-medium text-gray-300">Apellidos</label>
            <input id="apellidos" name="apellidos" type="text" required
                class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-400"
                placeholder="Apellidos" 
                oninvalid="this.setCustomValidity('Por favor, ingresa tus apellidos')"
                oninput="this.setCustomValidity('')" />
        </div>

        <!-- Imagen -->
        <div>
            <label for="imagen" class="block text-sm font-medium text-gray-300">Foto de perfil</label>
            <input id="imagen" name="imagen" type="file" accept="image/*"
                class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-white file:bg-gray-700 file:border-none file:px-4 file:py-2 file:cursor-pointer"
                oninvalid="this.setCustomValidity('Por favor, sube una imagen válida')"
                oninput="this.setCustomValidity('')" />
        </div>

        <!-- Correo -->
        <div>
            <label for="correo" class="block text-sm font-medium text-gray-300">Correo electrónico</label>
            <input id="correo" name="correo" type="email" required
                class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-400"
                placeholder="correo@ejemplo.com"
                pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                oninvalid="this.setCustomValidity('Por favor, ingresa un correo válido (ejemplo@dominio.com)')"
                oninput="this.setCustomValidity('')" />
        </div>

        <!-- Contraseña -->
        <div x-data="{ show: false }">
            <label for="contraseña" class="block text-sm font-medium text-gray-300">Contraseña</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" id="contraseña" name="contraseña" required
                    class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 pr-10 focus:outline-none focus:ring-2 focus:ring-green-400"
                    placeholder="********" 
                    oninvalid="this.setCustomValidity('Por favor, ingresa una contraseña')"
                    oninput="this.setCustomValidity('')" />

                <!-- Botón de mostrar/ocultar -->
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-200 focus:outline-none"
                    tabindex="-1">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.269-2.943-9.543-7a9.956 9.956 0 012.215-3.293m3.846-2.368A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.953 9.953 0 01-1.249 2.592M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3l18 18" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Teléfono -->
        <div>
            <label for="telefono" class="block text-sm font-medium text-gray-300">Teléfono</label>
            <input id="telefono" name="telefono" type="tel" required maxlength="10"
                pattern="^\d{10}$"
                class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-400"
                placeholder="Ej. 33 1234 5678"
                oninvalid="this.setCustomValidity('Por favor, ingresa un teléfono válido de 10 dígitos')"
                oninput="this.setCustomValidity('')" />
        </div>

        <!-- Dirección -->
        <div>
            <label for="direccion" class="block text-sm font-medium text-gray-300">Dirección</label>
            <textarea id="direccion" name="direccion" rows="2" required
                class="w-full px-3 py-2 border border-gray-600 rounded bg-gray-900 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-400"
                placeholder="Dirección completa"
                oninvalid="this.setCustomValidity('Por favor, ingresa tu dirección')"
                oninput="this.setCustomValidity('')"></textarea>
        </div>

        <!-- Botón enviar -->
        <div>
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded focus:outline-none focus:ring-2 focus:ring-green-400">
                Registrarme
            </button>
        </div>

    </form>
</div>

            <div style="    padding: 1rem; max-width: 400px; margin: auto;">
                <div
                    style="display: flex; align-items: center; color: #9ca3af; font-size: 0.875rem; font-family: sans-serif;">
                    <div style="flex-grow: 1; border-top: 1px solid #4b5563;"></div>
                    <span style="padding: 0 1rem; white-space: nowrap;">O continúa con</span>
                    <div style="flex-grow: 1; border-top: 1px solid #4b5563;"></div>
                </div>
            </div>


            <!-- Botones sociales solo con iconos -->
            <div class="flex justify-center space-x-4">
                <!-- Google -->
                <a href="#" aria-label="Continuar con Google"
                    class="p-3 rounded-full bg-gray-800 hover:bg-gray-700 border border-gray-600 transition">
                    <svg class="w-8 h-8" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#4285F4"
                            d="M533.5 278.4c0-18.6-1.5-37.3-4.6-55.4H272v104.9h146.9c-6.3 33.7-25.7 62.3-54.7 81.5v67.8h88.4c51.7-47.7 81.9-118 81.9-199.8z" />
                        <path fill="#34A853"
                            d="M272 544.3c73.8 0 135.7-24.3 180.9-65.9l-88.4-67.8c-24.5 16.5-55.8 26.3-92.5 26.3-71 0-131.2-47.9-152.9-112.3H26.4v70.6c45.3 89 137.8 149.1 245.6 149.1z" />
                        <path fill="#FBBC05"
                            d="M119.1 324.6c-9.6-28.3-9.6-58.8 0-87.1v-70.6H26.4c-36.1 70.5-36.1 154.7 0 225.2l92.7-67.5z" />
                        <path fill="#EA4335"
                            d="M272 107.7c39.7 0 75.4 13.7 103.5 40.6l77.6-77.6C400.7 24 341.8 0 272 0 164.2 0 71.7 60.1 26.4 149.1l92.7 70.6c21.7-64.5 81.9-112.3 152.9-112.3z" />
                    </svg>
                </a>

                <!-- Facebook -->
                <a href="#" aria-label="Continuar con Facebook"
                    class="p-3 rounded-full bg-gray-800 hover:bg-gray-700 border border-gray-600 transition">
                    <svg class="w-8 h-8" fill="#1877F2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M22.675 0h-21.35C.6 0 0 .6 0 1.325v21.351C0 23.4.6 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.658-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.796.716-1.796 1.767v2.317h3.59l-.467 3.622h-3.123V24h6.116c.724 0 1.324-.6 1.324-1.324V1.325C24 .6 23.4 0 22.675 0z" />
                    </svg>
                </a>

                <!-- Apple -->
                <a href="#" aria-label="Continuar con Apple"
                    class="p-3 rounded-full bg-gray-800 hover:bg-gray-700 border border-gray-600 transition flex items-center justify-center">
                    <svg class="w-8 h-8" viewBox="0 0 384 512" fill="white" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M318.7 268c-.2-37.2 16.4-65.4 51-85.9-19.1-27.8-47.6-43.3-85.6-46.6-35.9-3.2-75 20.7-89 20.7s-46.7-20-76.7-19.5C76 137.3 39.6 160 20.4 198.8c-41 82.3-10.5 204.1 29.5 271.1 19.5 32.5 42.7 68.9 73.3 67.6 29.3-1.3 40.4-19 75.9-19s44.7 19 76.1 18.4c31.4-.6 51.3-33.1 70.4-65.7 22.1-38.5 31.2-75.7 31.1-77.7-.7-1.8-59.7-22.9-60.1-90.5zM240.7 85.7C265 56.9 261.6 30.3 260.4 21.3c-21.4 1.2-46.3 14.4-61.2 32-13.5 15.6-25.2 40.5-21.9 64.4 23.2 1.8 47.1-11.7 63.4-32z" />
                    </svg>
                </a>

            </div>
        </div>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
@endsection
