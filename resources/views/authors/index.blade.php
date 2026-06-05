@extends('layouts.app')

@section('title', 'Listado de Autores')

@section('content')
<div class="bg-gray-800 rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-white">Listado de Autores</h2>
        <a href="{{ route('authors.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            + Nuevo Autor
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Nacionalidad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Libros</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-gray-800 divide-y divide-gray-700">
                @forelse($authors as $author)
                <tr class="hover:bg-gray-700 transition">
                    <td class="px-6 py-4 text-gray-300">{{ $author->id }}</td>
                    <td class="px-6 py-4 font-medium text-white">{{ $author->name }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ $author->nationality }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-900 text-blue-300 px-2 py-1 rounded-full text-sm">
                            {{ $author->books->count() }} libros
                        </span>
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('authors.edit', $author->id) }}" class="text-blue-400 hover:text-blue-300">Editar</a>
                        <form action="{{ route('authors.destroy', $author->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('¿Eliminar este autor?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-400">No hay autores registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-700">
        {{ $authors->links() }}
    </div>
</div>
@endsection