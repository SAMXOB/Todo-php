<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas Pendientes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-6 p-4">
            <div class="flex justify-center space-x-4 flex-wrap gap-2">
                <a href="{{ route('tasks.index') }}" class="text-blue-600 font-semibold">Tareas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('tips.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Calculadora de Propinas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('passwords.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Generador de Contraseñas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('expenses.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Gastos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Sistema de Reservas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('notes.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Notas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Calendario de Eventos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('recipes.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Recetas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('stopwatch.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Cronómetro</a>
            </div>
        </nav>

        <!-- Título -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">📝 Gestor de Tareas Pendientes</h1>
            <p class="text-gray-600 mt-2">Organiza tus tareas de manera efectiva</p>
        </div>

        <!-- Formulario para agregar tarea -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Agregar Nueva Tarea</h2>
                <form action="{{ route('tasks.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input
                        type="text"
                        name="title"
                        placeholder="¿Qué necesitas hacer?"
                        class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    <button
                        type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200"
                    >
                        Agregar
                    </button>
                </form>
                @error('title')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Lista de tareas -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Mis Tareas</h2>

                @if($tasks->isEmpty())
                    <div class="text-center py-8">
                        <p class="text-gray-500 text-lg">No hay tareas pendientes</p>
                        <p class="text-gray-400 text-sm mt-2">¡Agrega una tarea para comenzar!</p>
                    </div>
                @else
                    <ul class="space-y-3">
                        @foreach($tasks as $task)
                            <li class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                                <div class="flex items-center flex-1">
                                    <form action="{{ route('tasks.update', $task) }}" method="POST" class="mr-3">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="hidden"
                                            name="completed"
                                            value="{{ $task->completed ? '0' : '1' }}"
                                        >
                                        <input
                                            type="checkbox"
                                            {{ $task->completed ? 'checked' : '' }}
                                            onchange="this.form.submit()"
                                            class="w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500 cursor-pointer"
                                        >
                                    </form>
                                    <span class="{{ $task->completed ? 'line-through text-gray-400' : 'text-gray-800' }} text-lg">
                                        {{ $task->title }}
                                    </span>
                                </div>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition duration-200"
                                        onclick="return confirm('¿Estás seguro de eliminar esta tarea?')"
                                    >
                                        Eliminar
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Estadísticas -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Total de tareas: <strong>{{ $tasks->count() }}</strong></span>
                            <span>Completadas: <strong>{{ $tasks->where('completed', true)->count() }}</strong></span>
                            <span>Pendientes: <strong>{{ $tasks->where('completed', false)->count() }}</strong></span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
