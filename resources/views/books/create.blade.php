@extends('layouts.app')

@section('title', 'Nuevo Libro')

@section('content')
<div class="bg-gray-800 rounded-lg shadow p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-white">Nuevo Libro</h2>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-300 font-medium mb-2">Título *</label>
            <input type="text" name="title" value="{{ old('title') }}" 
                   class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
            @error('title') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 font-medium mb-2">Autor *</label>
            <select name="author_id" class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Seleccione un autor</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
            @error('author_id') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 font-medium mb-2">Resumen *</label>
            <textarea name="summary" rows="5" class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('summary') }}</textarea>
            @error('summary') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-300 font-medium mb-2">Portada</label>
            <input type="file" name="cover" accept="image/*" class="w-full bg-gray-700 text-white border border-gray-600 rounded-lg px-3 py-2">
            <p class="text-sm text-gray-400 mt-1">Formatos: JPG, PNG, GIF (Máx. 2MB)</p>
            @error('cover') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('books.index') }}" class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-4 py-2 rounded-lg transition">
                Cancelar
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                Guardar
            </button>
        </div>
    </form>
</div>
@endsection