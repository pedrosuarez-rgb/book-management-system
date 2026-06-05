<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestión')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900">
    <nav class="bg-gray-800 border-b border-gray-700 text-white shadow-lg">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <span class="text-2xl"></span>
                    <h1 class="text-xl font-bold">Sistema de Gestión de Libros</h1>
                </div>
                <div class="space-x-6">
                    <a href="{{ route('books.index') }}" class="text-gray-300 hover:text-white transition">Libros</a>
                    <a href="{{ route('authors.index') }}" class="text-gray-300 hover:text-white transition">Autores</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-8">
        @if(session('success'))
            <div class="bg-green-900 border-l-4 border-green-500 text-green-300 p-4 mb-6 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>