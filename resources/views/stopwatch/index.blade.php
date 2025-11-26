<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cronómetro Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-8 p-4">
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
                <a href="{{ route('recipes.index') }}" class="text-gray-700 hover:text-blue-600">Recetas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('stopwatch.index') }}" class="text-blue-600 font-semibold">Cronómetro</a>
            </div>
        </nav>

        <!-- Contenedor Principal -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12">
            <!-- Encabezado -->
            <div class="text-center mb-8">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-2">⏱️ Cronómetro Online</h1>
                <p class="text-gray-600">Inicio, pausa, reinicio y registro de vueltas</p>
            </div>

            <!-- Display del Cronómetro -->
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-8 md:p-12 mb-8 shadow-lg">
                <div id="display" class="text-center font-mono text-6xl md:text-8xl font-bold text-white tracking-wider">
                    00:00:00.00
                </div>
            </div>

            <!-- Controles -->
            <div class="flex flex-wrap justify-center gap-4 mb-8">
                <button id="startBtn" onclick="start()" class="px-8 py-4 bg-green-600 text-white text-xl font-semibold rounded-lg hover:bg-green-700 transition shadow-lg transform hover:scale-105">
                    ▶️ Iniciar
                </button>
                <button id="pauseBtn" onclick="pause()" disabled class="px-8 py-4 bg-yellow-600 text-white text-xl font-semibold rounded-lg hover:bg-yellow-700 transition shadow-lg transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                    ⏸️ Pausar
                </button>
                <button id="resetBtn" onclick="reset()" class="px-8 py-4 bg-red-600 text-white text-xl font-semibold rounded-lg hover:bg-red-700 transition shadow-lg transform hover:scale-105">
                    🔄 Reiniciar
                </button>
                <button id="lapBtn" onclick="recordLap()" disabled class="px-8 py-4 bg-blue-600 text-white text-xl font-semibold rounded-lg hover:bg-blue-700 transition shadow-lg transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                    🏁 Vuelta
                </button>
            </div>

            <!-- Registro de Vueltas -->
            <div class="mt-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-gray-800">📋 Registro de Vueltas</h2>
                    <button onclick="clearLaps()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition text-sm">
                        Limpiar Todo
                    </button>
                </div>
                <div id="lapsContainer" class="bg-gray-50 rounded-lg p-4 max-h-96 overflow-y-auto">
                    <p class="text-gray-400 text-center py-8" id="noLapsMsg">No hay vueltas registradas</p>
                </div>
            </div>

            <!-- Estadísticas -->
            <div id="stats" class="hidden mt-8 grid md:grid-cols-3 gap-4">
                <div class="bg-blue-50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 mb-1">Vuelta más rápida</div>
                    <div id="fastestLap" class="text-xl font-bold text-blue-600">--</div>
                </div>
                <div class="bg-green-50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 mb-1">Vuelta más lenta</div>
                    <div id="slowestLap" class="text-xl font-bold text-green-600">--</div>
                </div>
                <div class="bg-purple-50 rounded-lg p-4 text-center">
                    <div class="text-sm text-gray-600 mb-1">Promedio</div>
                    <div id="averageLap" class="text-xl font-bold text-purple-600">--</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let startTime = 0;
        let elapsedTime = 0;
        let timerInterval = null;
        let isRunning = false;
        let laps = [];
        let lapCount = 0;

        const display = document.getElementById('display');
        const startBtn = document.getElementById('startBtn');
        const pauseBtn = document.getElementById('pauseBtn');
        const lapBtn = document.getElementById('lapBtn');
        const lapsContainer = document.getElementById('lapsContainer');
        const noLapsMsg = document.getElementById('noLapsMsg');
        const statsDiv = document.getElementById('stats');

        function start() {
            if (!isRunning) {
                startTime = Date.now() - elapsedTime;
                timerInterval = setInterval(updateTime, 10);
                isRunning = true;
                startBtn.disabled = true;
                pauseBtn.disabled = false;
                lapBtn.disabled = false;
            }
        }

        function pause() {
            if (isRunning) {
                clearInterval(timerInterval);
                isRunning = false;
                startBtn.disabled = false;
                pauseBtn.disabled = true;
                lapBtn.disabled = true;
            }
        }

        function reset() {
            clearInterval(timerInterval);
            startTime = 0;
            elapsedTime = 0;
            isRunning = false;
            display.textContent = '00:00:00.00';
            startBtn.disabled = false;
            pauseBtn.disabled = true;
            lapBtn.disabled = true;
        }

        function updateTime() {
            elapsedTime = Date.now() - startTime;
            display.textContent = formatTime(elapsedTime);
        }

        function formatTime(ms) {
            const totalSeconds = Math.floor(ms / 1000);
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;
            const centiseconds = Math.floor((ms % 1000) / 10);

            return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}.${String(centiseconds).padStart(2, '0')}`;
        }

        function recordLap() {
            if (isRunning) {
                lapCount++;
                const currentTime = elapsedTime;
                const lapTime = lapCount === 1 ? currentTime : currentTime - laps[laps.length - 1].cumulative;

                laps.push({
                    number: lapCount,
                    time: lapTime,
                    cumulative: currentTime,
                    formatted: formatTime(lapTime)
                });

                renderLaps();
                updateStats();
            }
        }

        function renderLaps() {
            if (laps.length === 0) {
                noLapsMsg.classList.remove('hidden');
                statsDiv.classList.add('hidden');
                return;
            }

            noLapsMsg.classList.add('hidden');
            statsDiv.classList.remove('hidden');

            let html = '<div class="space-y-2">';
            // Mostrar en orden inverso (más reciente primero)
            for (let i = laps.length - 1; i >= 0; i--) {
                const lap = laps[i];
                const isFastest = lap.time === Math.min(...laps.map(l => l.time));
                const isSlowest = lap.time === Math.max(...laps.map(l => l.time));

                let bgClass = 'bg-white';
                let badgeClass = '';
                let badge = '';

                if (isFastest && laps.length > 1) {
                    bgClass = 'bg-green-50 border-green-300';
                    badgeClass = 'text-green-700 bg-green-200';
                    badge = '🏆 Rápida';
                } else if (isSlowest && laps.length > 1) {
                    bgClass = 'bg-red-50 border-red-300';
                    badgeClass = 'text-red-700 bg-red-200';
                    badge = '🐢 Lenta';
                }

                html += `
                    <div class="flex justify-between items-center p-3 rounded-lg border ${bgClass}">
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-gray-700 text-lg">Vuelta #${lap.number}</span>
                            ${badge ? `<span class="text-xs px-2 py-1 rounded ${badgeClass}">${badge}</span>` : ''}
                        </div>
                        <div class="flex gap-4">
                            <div class="text-right">
                                <div class="text-xs text-gray-500">Tiempo parcial</div>
                                <div class="font-mono font-bold text-lg">${lap.formatted}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">Acumulado</div>
                                <div class="font-mono text-gray-600">${formatTime(lap.cumulative)}</div>
                            </div>
                        </div>
                    </div>
                `;
            }
            html += '</div>';

            lapsContainer.innerHTML = html;
        }

        function updateStats() {
            if (laps.length === 0) return;

            const lapTimes = laps.map(l => l.time);
            const fastest = Math.min(...lapTimes);
            const slowest = Math.max(...lapTimes);
            const average = lapTimes.reduce((a, b) => a + b, 0) / lapTimes.length;

            document.getElementById('fastestLap').textContent = formatTime(fastest);
            document.getElementById('slowestLap').textContent = formatTime(slowest);
            document.getElementById('averageLap').textContent = formatTime(average);
        }

        function clearLaps() {
            if (confirm('¿Estás seguro de que quieres borrar todas las vueltas registradas?')) {
                laps = [];
                lapCount = 0;
                noLapsMsg.classList.remove('hidden');
                lapsContainer.innerHTML = '<p class="text-gray-400 text-center py-8" id="noLapsMsg">No hay vueltas registradas</p>';
                statsDiv.classList.add('hidden');
            }
        }

        // Atajos de teclado
        document.addEventListener('keydown', (e) => {
            if (e.code === 'Space') {
                e.preventDefault();
                if (isRunning) {
                    pause();
                } else {
                    start();
                }
            } else if (e.code === 'KeyR') {
                e.preventDefault();
                reset();
            } else if (e.code === 'KeyL' && isRunning) {
                e.preventDefault();
                recordLap();
            }
        });
    </script>
</body>
</html>
