<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Notas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-6 p-4">
            <div class="flex justify-center space-x-4 flex-wrap gap-2">
                <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Tareas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('tips.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Calculadora de Propinas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('passwords.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Generador de Contraseñas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('expenses.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Gastos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Sistema de Reservas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('notes.index') }}" class="text-blue-600 font-semibold">Gestor de Notas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Calendario de Eventos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('recipes.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Recetas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('stopwatch.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Cronómetro</a>
            </div>
        </nav>

        <!-- Mensajes -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto mb-6">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Título -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">📝 Gestor de Notas</h1>
            <p class="text-gray-600 mt-2">Organiza tus ideas y pensamientos</p>
        </div>

        <!-- Barra de búsqueda y filtros -->
        <div class="max-w-7xl mx-auto mb-6">
            <div class="bg-white rounded-lg shadow-md p-4">
                <form method="GET" action="{{ route('notes.index') }}" class="flex flex-col md:flex-row gap-4">
                    <!-- Búsqueda -->
                    <div class="flex-1">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="🔍 Buscar en título, contenido o categoría..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <!-- Filtro por categoría -->
                    <div class="md:w-64">
                        <select
                            name="category"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onchange="this.form.submit()"
                        >
                            <option value="">Todas las categorías</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Botón Buscar -->
                    <button
                        type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200"
                    >
                        Buscar
                    </button>

                    <!-- Limpiar filtros -->
                    @if(request('search') || request('category'))
                        <a
                            href="{{ route('notes.index') }}"
                            class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition duration-200 text-center"
                        >
                            Limpiar
                        </a>
                    @endif

                    <!-- Botón nueva nota -->
                    <button
                        type="button"
                        onclick="openCreateModal()"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200 whitespace-nowrap"
                    >
                        + Nueva Nota
                    </button>
                </form>
            </div>
        </div>

        <!-- Grid de Notas -->
        <div class="max-w-7xl mx-auto">
            @if($notes->isEmpty())
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <div class="text-6xl mb-4">📄</div>
                    <h2 class="text-2xl font-semibold text-gray-800 mb-2">No hay notas</h2>
                    <p class="text-gray-600 mb-4">Comienza creando tu primera nota</p>
                    <button
                        onclick="openCreateModal()"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200"
                    >
                        Crear Primera Nota
                    </button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach($notes as $note)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden border-t-4 hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1"
                             style="border-top-color: {{ $note->color }}">
                            <!-- Header -->
                            <div class="p-4 pb-2">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="font-bold text-lg text-gray-800 flex-1 pr-2">{{ $note->title }}</h3>
                                    <div class="flex gap-1">
                                        <!-- Pin -->
                                        <form action="{{ route('notes.togglePin', $note) }}" method="POST" class="inline">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="text-xl hover:scale-125 transition-transform"
                                                title="{{ $note->is_pinned ? 'Desfijar' : 'Fijar' }}"
                                            >
                                                {{ $note->is_pinned ? '📌' : '📍' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Categoría -->
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                    {{ $note->category }}
                                </span>
                            </div>

                            <!-- Contenido -->
                            <div class="px-4 pb-4">
                                <p class="text-gray-600 text-sm line-clamp-6 whitespace-pre-wrap">{{ $note->content }}</p>
                            </div>

                            <!-- Footer -->
                            <div class="px-4 pb-4 pt-2 border-t border-gray-100">
                                <div class="flex justify-between items-center text-xs text-gray-500 mb-3">
                                    <span>{{ $note->created_at->diffForHumans() }}</span>
                                    <span>{{ $note->updated_at->format('d/m/Y') }}</span>
                                </div>

                                <!-- Botones de acción -->
                                <div class="flex gap-2">
                                    <button
                                        data-id="{{ $note->id }}"
                                        data-title="{{ $note->title }}"
                                        data-content="{{ $note->content }}"
                                        data-category="{{ $note->category }}"
                                        data-color="{{ $note->color }}"
                                        onclick="openEditModalFromData(this)"
                                        class="flex-1 px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 transition"
                                    >
                                        ✏️ Editar
                                    </button>
                                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            onclick="return confirm('¿Eliminar esta nota?')"
                                            class="w-full px-3 py-2 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition"
                                        >
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Estadísticas -->
                <div class="mt-8 bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">📊 Estadísticas</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-blue-600">{{ $notes->count() }}</p>
                            <p class="text-sm text-gray-600">Total de notas</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-yellow-600">{{ $notes->where('is_pinned', true)->count() }}</p>
                            <p class="text-sm text-gray-600">Fijadas</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-green-600">{{ $categories->count() }}</p>
                            <p class="text-sm text-gray-600">Categorías</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-purple-600">{{ $notes->where('created_at', '>=', now()->subDays(7))->count() }}</p>
                            <p class="text-sm text-gray-600">Esta semana</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Crear/Editar Nota -->
    <div id="noteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Nueva Nota</h2>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                </div>

                <form id="noteForm" method="POST" action="{{ route('notes.store') }}">
                    @csrf
                    <input type="hidden" id="noteMethod" name="_method" value="POST">

                    <!-- Título -->
                    <div class="mb-4">
                        <label for="noteTitle" class="block text-sm font-medium text-gray-700 mb-2">Título *</label>
                        <input
                            type="text"
                            id="noteTitle"
                            name="title"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Escribe un título..."
                        >
                    </div>

                    <!-- Categoría -->
                    <div class="mb-4">
                        <label for="noteCategory" class="block text-sm font-medium text-gray-700 mb-2">Categoría</label>
                        <div class="flex gap-2">
                            <input
                                type="text"
                                id="noteCategory"
                                name="category"
                                list="categoriesList"
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Ej: Personal, Trabajo, Ideas..."
                            >
                            <datalist id="categoriesList">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <!-- Color -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                        <div class="flex gap-2 flex-wrap">
                            @foreach($colors as $colorValue => $colorName)
                                <label class="cursor-pointer">
                                    <input
                                        type="radio"
                                        name="color"
                                        value="{{ $colorValue }}"
                                        class="hidden peer"
                                        {{ $colorValue === '#3B82F6' ? 'checked' : '' }}
                                    >
                                    <div
                                        class="w-10 h-10 rounded-full border-4 border-transparent peer-checked:border-gray-800 hover:scale-110 transition-transform"
                                        style="background-color: {{ $colorValue }}"
                                        title="{{ $colorName }}"
                                    ></div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="mb-4">
                        <label for="noteContent" class="block text-sm font-medium text-gray-700 mb-2">Contenido *</label>
                        <textarea
                            id="noteContent"
                            name="content"
                            rows="8"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Escribe el contenido de tu nota..."
                        ></textarea>
                    </div>

                    <!-- Botones -->
                    <div class="flex gap-3">
                        <button
                            type="submit"
                            class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200"
                        >
                            Guardar Nota
                        </button>
                        <button
                            type="button"
                            onclick="closeModal()"
                            class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition duration-200"
                        >
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Nueva Nota';
            document.getElementById('noteForm').action = '{{ route("notes.store") }}';
            document.getElementById('noteMethod').value = 'POST';
            document.getElementById('noteTitle').value = '';
            document.getElementById('noteCategory').value = '';
            document.getElementById('noteContent').value = '';

            // Seleccionar el color por defecto (azul)
            const colorRadios = document.querySelectorAll('input[name="color"]');
            colorRadios.forEach(radio => {
                radio.checked = radio.value === '#3B82F6';
            });

            document.getElementById('noteModal').classList.remove('hidden');
        }

        function openEditModalFromData(button) {
            const id = button.getAttribute('data-id');
            const title = button.getAttribute('data-title');
            const content = button.getAttribute('data-content');
            const category = button.getAttribute('data-category');
            const color = button.getAttribute('data-color');

            openEditModal(id, title, content, category, color);
        }

        function openEditModal(id, title, content, category, color) {
            document.getElementById('modalTitle').textContent = 'Editar Nota';
            document.getElementById('noteForm').action = `/notes/${id}`;
            document.getElementById('noteMethod').value = 'PATCH';
            document.getElementById('noteTitle').value = title;
            document.getElementById('noteCategory').value = category;
            document.getElementById('noteContent').value = content;

            // Seleccionar el color
            const colorRadios = document.querySelectorAll('input[name="color"]');
            colorRadios.forEach(radio => {
                radio.checked = radio.value === color;
            });

            document.getElementById('noteModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('noteModal').classList.add('hidden');
        }

        // Cerrar modal con tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Cerrar modal al hacer clic fuera
        document.getElementById('noteModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
