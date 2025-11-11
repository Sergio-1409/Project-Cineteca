@extends('layout.base')

@section('titulo', 'Mi Perfil')

@section('contenido')
<div class="max-w-3xl mx-auto py-12 px-6 bg-gray-800 rounded-xl shadow-lg text-white">
    <h1 class="text-4xl font-extrabold mb-10 text-pink-400 text-center tracking-wide animate-pulse">
        Editar Perfil
    </h1>

    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded mb-6 shadow-md text-center font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('Perfil.update', $cliente->id_cliente) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Nombre --}}
        <div>
            <label for="nombre" class="block mb-2 font-semibold text-lg">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre) }}"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition" required>
            @error('nombre')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Apellidos --}}
        <div>
            <label for="apellidos" class="block mb-2 font-semibold text-lg">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition" required>
            @error('apellidos')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Correo --}}
        <div>
            <label for="correo" class="block mb-2 font-semibold text-lg">Correo</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo', $cliente->correo) }}"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition" required>
            @error('correo')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Teléfono --}}
        <div>
            <label for="telefono" class="block mb-2 font-semibold text-lg">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition">
            @error('telefono')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Dirección --}}
        <div>
            <label for="direccion" class="block mb-2 font-semibold text-lg">Dirección</label>
            <textarea id="direccion" name="direccion" rows="3"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition">{{ old('direccion', $cliente->direccion) }}</textarea>
            @error('direccion')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div>
            <label for="contraseña" class="block mb-2 font-semibold text-lg">Nueva Contraseña (opcional)</label>
            <input type="password" id="contraseña" name="contraseña"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition">
            @error('contraseña')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Imagen --}}
        <div>
            <label for="imagen" class="block mb-2 font-semibold text-lg">Imagen de Perfil</label>
            @if ($cliente->imagen)
                <img src="{{ $cliente->imagen }}" alt="Imagen actual"
                    class="w-32 h-32 rounded-full mb-4 object-cover border-2 border-pink-500 mx-auto">
            @endif
            <input type="file" id="imagen" name="imagen"
                class="w-full rounded-md bg-gray-700 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500 transition">
            @error('imagen')
                <p class="text-red-500 mt-1 text-sm">{{ $message }}</p>
            @enderror
        </div>

        {{-- Botón --}}
        <div class="flex justify-center">
            <button type="submit"
                class="bg-pink-500 hover:bg-pink-600 transition px-10 py-3 rounded-full font-semibold text-lg shadow-lg">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection
