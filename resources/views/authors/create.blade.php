@extends('layouts.app')

@section('title', 'Nuevo Autor')

@section('content')
<div class="bg-gray-900 rounded-lg shadow p-6 max-w-md mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-white">Nuevo Autor</h2>

    <form action="{{ route('authors.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-300 font-medium mb-2">Nombre *</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="w-full bg-gray-800 text-white border border-gray-700 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   required>
            @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 font-medium mb-2">Nacionalidad *</label>
            <input type="text" name="nationality" value="{{ old('nationality') }}" 
                   class="w-full bg-gray-800 text-white border border-gray-700 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   required>
            @error('nationality') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('authors.index') }}" class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-4 py-2 rounded-lg transition">
                Cancelar
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                Guardar
            </button>
        </div>
    </form>
</div>
@endsection