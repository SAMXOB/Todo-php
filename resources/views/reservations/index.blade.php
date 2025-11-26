<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reservas</title>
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
                <a href="{{ route('reservations.index') }}" class="text-blue-600 font-semibold">Sistema de Reservas</a>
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

        <!-- Mensajes de éxito/error -->
        @if(session('success'))
            <div class="max-w-6xl mx-auto mb-6">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-6xl mx-auto mb-6">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Título -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">🗓️ Sistema de Reservas</h1>
            <p class="text-gray-600 mt-2">Reserva citas y servicios en línea</p>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Formulario de Nueva Reserva -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">📝 Nueva Reserva</h2>

                <form action="{{ route('reservations.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Servicio -->
                    <div>
                        <label for="service_name" class="block text-sm font-medium text-gray-700 mb-2">Servicio *</label>
                        <select
                            id="service_name"
                            name="service_name"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required
                        >
                            <option value="">Selecciona un servicio</option>
                            @foreach($services as $service)
                                <option value="{{ $service }}">{{ $service }}</option>
                            @endforeach
                        </select>
                        @error('service_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fecha y Hora -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="reservation_date" class="block text-sm font-medium text-gray-700 mb-2">Fecha *</label>
                            <input
                                type="date"
                                id="reservation_date"
                                name="reservation_date"
                                min="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required
                                onchange="checkAvailability()"
                            >
                            @error('reservation_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="reservation_time" class="block text-sm font-medium text-gray-700 mb-2">Hora *</label>
                            <select
                                id="reservation_time"
                                name="reservation_time"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required
                            >
                                <option value="">Selecciona hora</option>
                                @foreach($availableSlots as $slot)
                                    <option value="{{ $slot }}">{{ $slot }}</option>
                                @endforeach
                            </select>
                            @error('reservation_time')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Datos del Cliente -->
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Nombre completo *</label>
                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Juan Pérez"
                            required
                        >
                        @error('customer_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input
                                type="email"
                                id="customer_email"
                                name="customer_email"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="juan@ejemplo.com"
                            >
                            @error('customer_email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">Teléfono</label>
                            <input
                                type="tel"
                                id="customer_phone"
                                name="customer_phone"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="555-1234"
                            >
                            @error('customer_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Notas -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notas adicionales</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Información adicional sobre tu reserva..."
                        ></textarea>
                        @error('notes')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200"
                    >
                        Crear Reserva
                    </button>
                </form>
            </div>

            <!-- Próximas Reservas -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">📅 Próximas Reservas</h2>

                @if($reservations->isEmpty())
                    <div class="text-center py-8">
                        <div class="text-6xl mb-4">📭</div>
                        <p class="text-gray-500">No hay reservas próximas</p>
                        <p class="text-gray-400 text-sm mt-2">Crea tu primera reserva para comenzar</p>
                    </div>
                @else
                    <div class="space-y-3 max-h-[600px] overflow-y-auto">
                        @foreach($reservations as $reservation)
                            <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-800">{{ $reservation->service_name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $reservation->customer_name }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $reservation->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $reservation->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        {{ $reservation->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                    ">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </div>

                                <div class="text-sm text-gray-600 mb-2">
                                    <p>📅 {{ $reservation->full_date_time }}</p>
                                    @if($reservation->customer_phone)
                                        <p>📞 {{ $reservation->customer_phone }}</p>
                                    @endif
                                    @if($reservation->customer_email)
                                        <p>📧 {{ $reservation->customer_email }}</p>
                                    @endif
                                    @if($reservation->notes)
                                        <p class="text-xs mt-1 italic">💬 {{ $reservation->notes }}</p>
                                    @endif
                                </div>

                                <div class="flex gap-2 mt-3">
                                    @if($reservation->status === 'pending')
                                        <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button
                                                type="submit"
                                                class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700 transition"
                                            >
                                                ✓ Confirmar
                                            </button>
                                        </form>
                                    @endif

                                    @if($reservation->status !== 'cancelled')
                                        <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button
                                                type="submit"
                                                class="px-3 py-1 bg-orange-600 text-white text-sm rounded hover:bg-orange-700 transition"
                                                onclick="return confirm('¿Cancelar esta reserva?')"
                                            >
                                                ✕ Cancelar
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition"
                                            onclick="return confirm('¿Eliminar esta reserva permanentemente?')"
                                        >
                                            🗑️ Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Tabla de Todas las Reservas -->
        <div class="max-w-6xl mx-auto mt-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">📊 Historial de Reservas</h2>

                @if($allReservations->isEmpty())
                    <p class="text-center text-gray-500 py-8">No hay reservas en el historial</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Servicio</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha y Hora</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contacto</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($allReservations as $reservation)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $reservation->service_name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $reservation->customer_name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $reservation->full_date_time }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                {{ $reservation->status === 'confirmed' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $reservation->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $reservation->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}
                                            ">
                                                {{ ucfirst($reservation->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <div class="text-xs">
                                                @if($reservation->customer_phone)
                                                    <div>📞 {{ $reservation->customer_phone }}</div>
                                                @endif
                                                @if($reservation->customer_email)
                                                    <div>📧 {{ $reservation->customer_email }}</div>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Estadísticas -->
                    <div class="mt-6 grid grid-cols-3 gap-4">
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Pendientes</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ $allReservations->where('status', 'pending')->count() }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Confirmadas</p>
                            <p class="text-2xl font-bold text-green-600">{{ $allReservations->where('status', 'confirmed')->count() }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-600">Canceladas</p>
                            <p class="text-2xl font-bold text-red-600">{{ $allReservations->where('status', 'cancelled')->count() }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Configurar fecha mínima al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('reservation_date');
            const today = new Date().toISOString().split('T')[0];
            dateInput.value = today;
        });

        // Función para verificar disponibilidad (se puede expandir para hacer peticiones AJAX)
        function checkAvailability() {
            const date = document.getElementById('reservation_date').value;
            const time = document.getElementById('reservation_time').value;

            if (date && time) {
                console.log('Verificando disponibilidad para:', date, time);
                // Aquí se puede agregar una llamada AJAX para verificar disponibilidad en tiempo real
            }
        }
    </script>
</body>
</html>
