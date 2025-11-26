<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de Eventos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-8 p-4">
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-blue-600">Tareas Pendientes</a>
                <span class="text-gray-400">|</span>
                <a href="/tips" class="text-gray-700 hover:text-blue-600">Tips</a>
                <span class="text-gray-400">|</span>
                <a href="/passwords" class="text-gray-700 hover:text-blue-600">Contraseñas</a>
                <span class="text-gray-400">|</span>
                <a href="/expenses" class="text-gray-700 hover:text-blue-600">Gastos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-blue-600">Reservas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('notes.index') }}" class="text-gray-700 hover:text-blue-600">Notas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('events.index') }}" class="text-blue-600 font-semibold">Calendario de Eventos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('recipes.index') }}" class="text-gray-700 hover:text-blue-600">Recetas</a>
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
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-3xl font-bold text-gray-800">📅 Calendario de Eventos</h1>
                <button onclick="openAddModal()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    ➕ Nuevo Evento
                </button>
            </div>

            <!-- Navegación del mes -->
            <div class="flex justify-between items-center mb-4">
                <a href="?month={{ $calendarData['prevMonth'] }}" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
                    ← Anterior
                </a>
                <h2 class="text-2xl font-semibold">{{ ucfirst($calendarData['monthName']) }} {{ $calendarData['year'] }}</h2>
                <a href="?month={{ $calendarData['nextMonth'] }}" class="bg-gray-200 px-4 py-2 rounded hover:bg-gray-300">
                    Siguiente →
                </a>
            </div>

            <!-- Filtros -->
            <form method="GET" class="flex gap-4 mb-4">
                <input type="hidden" name="month" value="{{ $currentMonth }}">
                <select name="category" class="border rounded px-4 py-2" onchange="this.form.submit()">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Calendario -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="grid grid-cols-7 gap-2 mb-2">
                <div class="text-center font-semibold text-gray-700 p-2">Lun</div>
                <div class="text-center font-semibold text-gray-700 p-2">Mar</div>
                <div class="text-center font-semibold text-gray-700 p-2">Mié</div>
                <div class="text-center font-semibold text-gray-700 p-2">Jue</div>
                <div class="text-center font-semibold text-gray-700 p-2">Vie</div>
                <div class="text-center font-semibold text-gray-700 p-2">Sáb</div>
                <div class="text-center font-semibold text-gray-700 p-2">Dom</div>
            </div>

            @foreach($calendarData['weeks'] as $week)
                <div class="grid grid-cols-7 gap-2 mb-2">
                    @foreach($week as $day)
                        <div class="border rounded min-h-[120px] p-2 {{ $day['day'] ? 'bg-white hover:bg-gray-50' : 'bg-gray-100' }} {{ isset($day['isToday']) && $day['isToday'] ? 'ring-2 ring-blue-500' : '' }}">
                            @if($day['day'])
                                <div class="font-semibold text-gray-700 mb-1">{{ $day['day'] }}</div>
                                @foreach($day['events'] as $event)
                                    <div class="text-xs p-1 mb-1 rounded cursor-pointer hover:opacity-80"
                                         style="background-color: {{ $event->color }}; color: white;"
                                         onclick="openEditModalFromData(this)"
                                         data-id="{{ $event->id }}"
                                         data-title="{{ $event->title }}"
                                         data-description="{{ $event->description }}"
                                         data-event-date="{{ $event->event_date->format('Y-m-d') }}"
                                         data-start-time="{{ $event->start_time }}"
                                         data-end-time="{{ $event->end_time }}"
                                         data-location="{{ $event->location }}"
                                         data-color="{{ $event->color }}"
                                         data-category="{{ $event->category }}"
                                         data-reminder-minutes="{{ $event->reminder_minutes }}"
                                         data-is-all-day="{{ $event->is_all_day ? '1' : '0' }}">
                                        {{ $event->start_time ? substr($event->start_time, 0, 5) : 'Todo el día' }} - {{ $event->title }}
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Próximos eventos -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">📌 Próximos Eventos</h2>
            @if($upcomingEvents->count() > 0)
                <div class="space-y-3">
                    @foreach($upcomingEvents as $event)
                        <div class="border-l-4 pl-4 py-2" style="border-color: {{ $event->color }}">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-800">{{ $event->title }}</h3>
                                    <p class="text-sm text-gray-600">
                                        📅 {{ $event->event_date->format('d/m/Y') }}
                                        @if(!$event->is_all_day)
                                            ⏰ {{ substr($event->start_time, 0, 5) }}
                                            @if($event->end_time)
                                                - {{ substr($event->end_time, 0, 5) }}
                                            @endif
                                        @else
                                            <span class="text-blue-600">Todo el día</span>
                                        @endif
                                    </p>
                                    @if($event->location)
                                        <p class="text-sm text-gray-600">📍 {{ $event->location }}</p>
                                    @endif
                                    @if($event->reminder_minutes)
                                        <p class="text-sm text-blue-600">🔔 {{ $event->reminder_text }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500 mt-1">🏷️ {{ $event->category }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <button onclick="openEditModalFromData(this)"
                                            data-id="{{ $event->id }}"
                                            data-title="{{ $event->title }}"
                                            data-description="{{ $event->description }}"
                                            data-event-date="{{ $event->event_date->format('Y-m-d') }}"
                                            data-start-time="{{ $event->start_time }}"
                                            data-end-time="{{ $event->end_time }}"
                                            data-location="{{ $event->location }}"
                                            data-color="{{ $event->color }}"
                                            data-category="{{ $event->category }}"
                                            data-reminder-minutes="{{ $event->reminder_minutes }}"
                                            data-is-all-day="{{ $event->is_all_day ? '1' : '0' }}"
                                            class="text-blue-600 hover:text-blue-800">✏️</button>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('¿Eliminar este evento?')" class="text-red-600 hover:text-red-800">🗑️</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No hay próximos eventos programados</p>
            @endif
        </div>
    </div>

    <!-- Modal para Agregar Evento -->
    <div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Nuevo Evento</h2>
                <button onclick="closeAddModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>
            <form action="{{ route('events.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                        <input type="text" name="title" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea name="description" rows="3" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha *</label>
                            <input type="date" name="event_date" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" name="is_all_day" onchange="toggleAllDay(this)" class="rounded">
                                Todo el día
                            </label>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4" id="timeFields">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hora inicio *</label>
                            <input type="time" name="start_time" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hora fin</label>
                            <input type="time" name="end_time" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación</label>
                        <input type="text" name="location" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                            <input type="text" name="category" value="General" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                            <select name="color" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                @foreach($colors as $hex => $name)
                                    <option value="{{ $hex }}" style="background-color: {{ $hex }}; color: white;">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Recordatorio</label>
                        <select name="reminder_minutes" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            <option value="">Sin recordatorio</option>
                            <option value="15">15 minutos antes</option>
                            <option value="30">30 minutos antes</option>
                            <option value="60">1 hora antes</option>
                            <option value="1440">1 día antes</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Guardar Evento</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal para Editar Evento -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-6 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Editar Evento</h2>
                <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Título *</label>
                        <input type="text" id="edit_title" name="title" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea id="edit_description" name="description" rows="3" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha *</label>
                            <input type="date" id="edit_event_date" name="event_date" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" id="edit_is_all_day" name="is_all_day" onchange="toggleEditAllDay(this)" class="rounded">
                                Todo el día
                            </label>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4" id="editTimeFields">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hora inicio *</label>
                            <input type="time" id="edit_start_time" name="start_time" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hora fin</label>
                            <input type="time" id="edit_end_time" name="end_time" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ubicación</label>
                        <input type="text" id="edit_location" name="location" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
                            <input type="text" id="edit_category" name="category" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                            <select id="edit_color" name="color" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                                @foreach($colors as $hex => $name)
                                    <option value="{{ $hex }}" style="background-color: {{ $hex }}; color: white;">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Recordatorio</label>
                        <select id="edit_reminder_minutes" name="reminder_minutes" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            <option value="">Sin recordatorio</option>
                            <option value="15">15 minutos antes</option>
                            <option value="30">30 minutos antes</option>
                            <option value="60">1 hora antes</option>
                            <option value="1440">1 día antes</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Actualizar Evento</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function openEditModalFromData(element) {
            const id = element.dataset.id;
            const title = element.dataset.title;
            const description = element.dataset.description || '';
            const eventDate = element.dataset.eventDate;
            const startTime = element.dataset.startTime;
            const endTime = element.dataset.endTime || '';
            const location = element.dataset.location || '';
            const color = element.dataset.color;
            const category = element.dataset.category;
            const reminderMinutes = element.dataset.reminderMinutes || '';
            const isAllDay = element.dataset.isAllDay === '1';

            document.getElementById('edit_title').value = title;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_event_date').value = eventDate;
            document.getElementById('edit_start_time').value = startTime;
            document.getElementById('edit_end_time').value = endTime;
            document.getElementById('edit_location').value = location;
            document.getElementById('edit_color').value = color;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_reminder_minutes').value = reminderMinutes;
            document.getElementById('edit_is_all_day').checked = isAllDay;

            toggleEditAllDay(document.getElementById('edit_is_all_day'));

            document.getElementById('editForm').action = `/events/${id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function toggleAllDay(checkbox) {
            const timeFields = document.getElementById('timeFields');
            const startTime = timeFields.querySelector('input[name="start_time"]');
            const endTime = timeFields.querySelector('input[name="end_time"]');

            if (checkbox.checked) {
                timeFields.style.display = 'none';
                startTime.required = false;
                startTime.value = '00:00';
            } else {
                timeFields.style.display = 'grid';
                startTime.required = true;
                startTime.value = '';
            }
        }

        function toggleEditAllDay(checkbox) {
            const timeFields = document.getElementById('editTimeFields');
            const startTime = timeFields.querySelector('#edit_start_time');
            const endTime = timeFields.querySelector('#edit_end_time');

            if (checkbox.checked) {
                timeFields.style.display = 'none';
                startTime.required = false;
            } else {
                timeFields.style.display = 'grid';
                startTime.required = true;
            }
        }

        // Cerrar modales con Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddModal();
                closeEditModal();
            }
        });
    </script>
</body>
</html>
