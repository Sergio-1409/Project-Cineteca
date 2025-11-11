@extends('layout.base')

@section('titulo', 'Contacto')

@section('contenido')
<div class="max-w-3xl mx-auto py-10 text-white">
    <h1 class="text-4xl font-extrabold text-pink-400 mb-8 text-center">Contáctanos</h1>

    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded mb-6 text-center">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contacto.enviar') }}" method="POST" class="bg-gray-800 p-8 rounded-lg shadow-lg">
        @csrf

        {{-- Nombre --}}
        <div class="mb-6">
            <label for="nombre" class="block mb-2 font-semibold">Nombre</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required
                class="w-full rounded bg-gray-700 text-white px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
            @error('nombre')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Correo --}}
        <div class="mb-6">
            <label for="correo" class="block mb-2 font-semibold">Correo Electrónico</label>
            <input type="email" name="correo" id="correo" value="{{ old('correo') }}" required
                class="w-full rounded bg-gray-700 text-white px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
            @error('correo')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Telefono --}}
        <div class="mb-6">
            <label for="telefono" class="block mb-2 font-semibold">Teléfono</label>
            <input type="text" name="telefono" id="telefono" value="{{ old('telefono') }}"
                class="w-full rounded bg-gray-700 text-white px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
            @error('telefono')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tipo de comentario --}}
        <div class="mb-6">
            <label for="tipo_comentario" class="block mb-2 font-semibold">Tipo de Comentario</label>
            <select name="tipo_comentario" id="tipo_comentario" class="w-full rounded bg-gray-700 text-white px-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                <option value="Queja" {{ old('tipo_comentario') == 'Queja' ? 'selected' : '' }}>Queja</option>
                <option value="Sugerencia" {{ old('tipo_comentario') == 'Sugerencia' ? 'selected' : '' }}>Sugerencia</option>
                <option value="Informacion" {{ old('tipo_comentario') == 'Informacion' ? 'selected' : '' }}>Información</option>
                <option value="Comentario" {{ old('tipo_comentario') == 'Comentario' ? 'selected' : '' }}>Comentario</option>
                <option value="Felicitacion" {{ old('tipo_comentario') == 'Felicitacion' ? 'selected' : '' }}>Felicitación</option>
                <option value="¿Problemas con tu compra?" {{ old('tipo_comentario') == '¿Problemas con tu compra?' ? 'selected' : '' }}>¿Problemas con tu compra?</option>
            </select>
            @error('tipo_comentario')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Mensaje --}}
        <div>
            <label for="mensaje" class="block mb-2 font-semibold">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" required
                class="w-full p-2 rounded bg-gray-700 text-white @error('mensaje') border-red-500 @enderror">{{ old('mensaje') }}</textarea>
            @error('mensaje')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-center">
            <button type="submit"
                class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-3 px-8 rounded shadow transition">
                Enviar Mensaje
            </button>
        </div>
    </form>
</div>
@endsection
