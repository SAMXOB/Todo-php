<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Recetas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-6 p-4">
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-blue-600">Tareas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('tips.index') }}" class="text-gray-700 hover:text-blue-600">Propinas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('passwords.index') }}" class="text-gray-700 hover:text-blue-600">Contraseñas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('expenses.index') }}" class="text-gray-700 hover:text-blue-600">Gastos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-blue-600">Reservas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('notes.index') }}" class="text-gray-700 hover:text-blue-600">Notas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-blue-600">Eventos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('recipes.index') }}" class="text-blue-600 font-semibold">Recetas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('stopwatch.index') }}" class="text-gray-700 hover:text-blue-600">Cronómetro</a>
            </div>
        </nav>

        <!-- Mensajes -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Encabezado -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Plataforma de Recetas</h1>
                    <p class="text-gray-600 mt-1">Busca, guarda y comparte tus mejores recetas</p>
                </div>
                <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    ➕ Nueva Receta
                </button>
            </div>

            <!-- Filtros / Búsqueda -->
            <form method="GET" class="grid md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Título, descripción, tags..." class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de comida</label>
                    <select name="meal_type" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                        <option value="">Todas</option>
                        @foreach($mealTypes as $type)
                            <option value="{{ $type }}" {{ request('meal_type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ingrediente</label>
                    <input type="text" name="ingredient" value="{{ request('ingredient') }}" placeholder="Ej: tomate" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex items-end">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="public_only" value="1" {{ request('public_only') ? 'checked' : '' }} onchange="this.form.submit()" /> Solo públicas
                    </label>
                </div>
                <div class="md:col-span-5 flex gap-3 justify-end">
                    <button type="submit" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Aplicar</button>
                    <a href="{{ route('recipes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Limpiar</a>
                </div>
            </form>
        </div>

        <!-- Listado de Recetas -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($recipes as $recipe)
                <div class="bg-white rounded-lg shadow-md p-5 flex flex-col">
                    <div class="flex justify-between items-start mb-3">
                        <h2 class="text-xl font-semibold text-gray-800">{{ $recipe->title }}</h2>
                        <div class="flex gap-2">
                            <button onclick="openEditModalFromData(this)"
                                data-id="{{ $recipe->id }}"
                                data-title="{{ $recipe->title }}"
                                data-description="{{ $recipe->description }}"
                                data-ingredients="{{ str_replace(["\r","\n"],'\\n',$recipe->ingredients) }}"
                                data-instructions="{{ str_replace(["\r","\n"],'\\n',$recipe->instructions) }}"
                                data-meal-type="{{ $recipe->meal_type }}"
                                data-cuisine-type="{{ $recipe->cuisine_type }}"
                                data-difficulty="{{ $recipe->difficulty }}"
                                data-prep-time="{{ $recipe->prep_time_minutes }}"
                                data-cook-time="{{ $recipe->cook_time_minutes }}"
                                data-servings="{{ $recipe->servings }}"
                                data-tags="{{ $recipe->tags }}"
                                data-is-public="{{ $recipe->is_public ? '1' : '0' }}"
                                class="text-blue-600 hover:text-blue-800">✏️</button>
                            <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" onsubmit="return confirm('¿Eliminar receta?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-800">🗑️</button>
                            </form>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mb-2">{{ $recipe->description }}</p>
                    <div class="text-xs text-gray-500 mb-2 flex flex-wrap gap-2">
                        @if($recipe->meal_type)<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded">🍽 {{ ucfirst($recipe->meal_type) }}</span>@endif
                        @if($recipe->cuisine_type)<span class="px-2 py-1 bg-green-100 text-green-700 rounded">🌍 {{ ucfirst($recipe->cuisine_type) }}</span>@endif
                        @if($recipe->difficulty)<span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded">⚙ {{ ucfirst($recipe->difficulty) }}</span>@endif
                        @if($recipe->total_time_minutes)<span class="px-2 py-1 bg-purple-100 text-purple-700 rounded">⏱ {{ $recipe->total_time_minutes }} min</span>@endif
                        <span class="px-2 py-1 bg-pink-100 text-pink-700 rounded">👥 {{ $recipe->servings }} porciones</span>
                        <span class="px-2 py-1 {{ $recipe->is_public ? 'bg-teal-100 text-teal-700' : 'bg-gray-200 text-gray-600' }} rounded">{{ $recipe->is_public ? 'Pública' : 'Privada' }}</span>
                    </div>
                    <details class="mb-3">
                        <summary class="cursor-pointer font-medium text-gray-700">Ingredientes</summary>
                        <pre class="mt-2 text-sm whitespace-pre-wrap text-gray-700">{{ $recipe->ingredients }}</pre>
                    </details>
                    <details class="mb-4">
                        <summary class="cursor-pointer font-medium text-gray-700">Instrucciones</summary>
                        <pre class="mt-2 text-sm whitespace-pre-wrap text-gray-700">{{ $recipe->instructions }}</pre>
                    </details>
                    @if($recipe->tags)
                        <div class="mt-auto pt-2 border-t text-xs text-gray-500">🏷 Tags: {{ $recipe->tags }}</div>
                    @endif
                    <form action="{{ route('recipes.togglePublic', $recipe) }}" method="POST" class="mt-3">
                        @csrf
                        <button class="w-full text-center px-3 py-2 rounded {{ $recipe->is_public ? 'bg-teal-600 text-white hover:bg-teal-700' : 'bg-gray-600 text-white hover:bg-gray-700' }}">{{ $recipe->is_public ? 'Hacer Privada' : 'Hacer Pública' }}</button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center py-8">No hay recetas registradas</p>
            @endforelse
        </div>
    </div>

    <!-- Modal Crear -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Nueva Receta</h2>
                <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>
            <form action="{{ route('recipes.store') }}" method="POST">
                @csrf
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                            <input type="text" name="title" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                            <textarea name="description" rows="2" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de comida</label>
                            <select name="meal_type" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                <option value="">Seleccione...</option>
                                @foreach($mealTypes as $type)
                                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de cocina</label>
                            <input type="text" name="cuisine_type" placeholder="Italiana, Mexicana..." class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dificultad</label>
                            <select name="difficulty" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                <option value="">Seleccione...</option>
                                @foreach($difficulties as $dif)
                                    <option value="{{ $dif }}">{{ ucfirst($dif) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prep (min)</label>
                                <input type="number" name="prep_time_minutes" min="0" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cocción (min)</label>
                                <input type="number" name="cook_time_minutes" min="0" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Porciones</label>
                                <input type="number" name="servings" min="1" value="1" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div class="flex items-center mt-6">
                                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                    <input type="checkbox" name="is_public" checked /> Pública
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tags (coma separados)</label>
                            <input type="text" name="tags" placeholder="rápida, saludable" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>
                    </div>
                    <div class="space-y-4 md:col-span-1">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ingredientes * (uno por línea)</label>
                            <textarea name="ingredients" rows="10" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="2 tomates\n1 cebolla\nAceite de oliva"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Instrucciones * (pasos)</label>
                            <textarea name="instructions" rows="10" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" placeholder="1. Picar vegetales\n2. Sofreír cebolla\n3. Añadir tomates"></textarea>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar Receta</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Editar Receta</h2>
                <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                            <input type="text" id="edit_title" name="title" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                            <textarea id="edit_description" name="description" rows="2" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de comida</label>
                            <select id="edit_meal_type" name="meal_type" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                <option value="">Seleccione...</option>
                                @foreach($mealTypes as $type)
                                    <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de cocina</label>
                            <input type="text" id="edit_cuisine_type" name="cuisine_type" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dificultad</label>
                            <select id="edit_difficulty" name="difficulty" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                <option value="">Seleccione...</option>
                                @foreach($difficulties as $dif)
                                    <option value="{{ $dif }}">{{ ucfirst($dif) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prep (min)</label>
                                <input type="number" id="edit_prep_time_minutes" name="prep_time_minutes" min="0" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cocción (min)</label>
                                <input type="number" id="edit_cook_time_minutes" name="cook_time_minutes" min="0" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Porciones</label>
                                <input type="number" id="edit_servings" name="servings" min="1" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                            </div>
                            <div class="flex items-center mt-6">
                                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                    <input type="checkbox" id="edit_is_public" name="is_public" /> Pública
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                            <input type="text" id="edit_tags" name="tags" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500" />
                        </div>
                    </div>
                    <div class="space-y-4 md:col-span-1">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ingredientes *</label>
                            <textarea id="edit_ingredients" name="ingredients" rows="10" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Instrucciones *</label>
                            <textarea id="edit_instructions" name="instructions" rows="10" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar Receta</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal(){ document.getElementById('addModal').classList.remove('hidden'); }
        function closeAddModal(){ document.getElementById('addModal').classList.add('hidden'); }
        function closeEditModal(){ document.getElementById('editModal').classList.add('hidden'); }

        function openEditModalFromData(el){
            const d = el.dataset;
            document.getElementById('edit_title').value = d.title;
            document.getElementById('edit_description').value = d.description || '';
            document.getElementById('edit_meal_type').value = d.mealType || '';
            document.getElementById('edit_cuisine_type').value = d.cuisineType || '';
            document.getElementById('edit_difficulty').value = d.difficulty || '';
            document.getElementById('edit_prep_time_minutes').value = d.prepTime || '';
            document.getElementById('edit_cook_time_minutes').value = d.cookTime || '';
            document.getElementById('edit_servings').value = d.servings || '1';
            document.getElementById('edit_tags').value = d.tags || '';
            document.getElementById('edit_is_public').checked = d.isPublic === '1';
            document.getElementById('edit_ingredients').value = (d.ingredients || '').replace(/\\n/g,"\n");
            document.getElementById('edit_instructions').value = (d.instructions || '').replace(/\\n/g,"\n");
            document.getElementById('editForm').action = `/recipes/${d.id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        document.addEventListener('keydown', e => { if(e.key==='Escape'){ closeAddModal(); closeEditModal(); }});
    </script>
</body>
</html>
