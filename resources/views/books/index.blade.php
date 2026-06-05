@extends('layouts.app')

@section('title', 'Listado de Libros')

@section('content')
<div class="bg-gray-800 rounded-lg shadow overflow-hidden">
    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-white">Listado de Libros</h2>
        <a href="{{ route('books.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            + Nuevo Libro
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Portada</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Título</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Autor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Resumen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-gray-800 divide-y divide-gray-700">
                @forelse($books as $book)
                <tr class="hover:bg-gray-700 transition">
                    <td class="px-6 py-4">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Portada" class="w-16 h-20 object-cover rounded shadow">
                        @else
                            <div class="w-16 h-20 bg-gray-700 rounded flex items-center justify-center text-gray-500 text-xs">
                                Sin imagen
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-medium text-white">{{ $book->title }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ $book->author->name }}</td>
                    <td class="px-6 py-4 text-gray-300 max-w-xs truncate">{{ Str::limit($book->summary, 50) }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('books.edit', $book->id) }}" class="text-blue-400 hover:text-blue-300">Editar</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300" onclick="return confirm('¿Eliminar este libro?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-400">No hay libros registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-700">
        {{ $books->links() }}
    </div>
</div>
@endsection