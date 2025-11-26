<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Propinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-6 p-4">
            <div class="flex justify-center space-x-4 flex-wrap gap-2">
                <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Tareas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('tips.index') }}" class="text-blue-600 font-semibold">Calculadora de Propinas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('passwords.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Generador de Contraseñas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('expenses.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Gastos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Sistema de Reservas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('notes.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Notas</a>
            </div>
        </nav>

        <div class="bg-white shadow-lg rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Calculadora de Propinas</h1>

            <!-- Formulario para calcular propina -->
            <div class="mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="billAmount" class="block text-sm font-medium text-gray-700 mb-2">Monto de la Cuenta ($)</label>
                        <input
                            type="number"
                            id="billAmount"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                        >
                    </div>
                    <div>
                        <label for="tipPercentage" class="block text-sm font-medium text-gray-700 mb-2">Porcentaje de Propina (%)</label>
                        <input
                            type="number"
                            id="tipPercentage"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="15"
                            min="0"
                            max="100"
                        >
                    </div>
                </div>
                <button
                    id="calculateBtn"
                    class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition-colors"
                >
                    Calcular Propina
                </button>
            </div>

            <!-- Resultados -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Resultados</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Propina</p>
                        <p id="tipAmount" class="text-xl font-bold text-green-600">$0.00</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total</p>
                        <p id="totalAmount" class="text-xl font-bold text-blue-600">$0.00</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Por Persona (si divide)</p>
                        <div class="flex items-center gap-2">
                            <input
                                type="number"
                                id="numPeople"
                                class="w-16 p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="1"
                                min="1"
                            >
                            <p id="perPersonAmount" class="text-xl font-bold text-purple-600">$0.00</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('calculateBtn').addEventListener('click', calculateTip);
        document.getElementById('billAmount').addEventListener('input', calculateTip);
        document.getElementById('tipPercentage').addEventListener('input', calculateTip);
        document.getElementById('numPeople').addEventListener('input', calculateTip);

        function calculateTip() {
            const billAmount = parseFloat(document.getElementById('billAmount').value) || 0;
            const tipPercentage = parseFloat(document.getElementById('tipPercentage').value) || 0;
            const numPeople = parseInt(document.getElementById('numPeople').value) || 1;

            const tipAmount = (billAmount * tipPercentage) / 100;
            const totalAmount = billAmount + tipAmount;
            const perPersonAmount = totalAmount / numPeople;

            document.getElementById('tipAmount').textContent = `$${tipAmount.toFixed(2)}`;
            document.getElementById('totalAmount').textContent = `$${totalAmount.toFixed(2)}`;
            document.getElementById('perPersonAmount').textContent = `$${perPersonAmount.toFixed(2)}`;
        }
    </script>
</body>
</html>
