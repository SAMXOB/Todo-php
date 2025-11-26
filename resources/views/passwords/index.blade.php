<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Contraseñas Seguras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <!-- Navegación -->
        <nav class="bg-white rounded-lg shadow-md mb-6 p-4">
            <div class="flex justify-center space-x-4 flex-wrap gap-2">
                <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Tareas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('tips.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Calculadora de Propinas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('passwords.index') }}" class="text-blue-600 font-semibold">Generador de Contraseñas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('expenses.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Gastos</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('reservations.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Sistema de Reservas</a>
                <span class="text-gray-400">|</span>
                <a href="{{ route('notes.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">Gestor de Notas</a>
            </div>
        </nav>

        <div class="bg-white shadow-lg rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Generador de Contraseñas Seguras</h1>

            <!-- Formulario para generar contraseña -->
            <div class="mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="passwordLength" class="block text-sm font-medium text-gray-700 mb-2">Longitud de la Contraseña</label>
                        <input
                            type="number"
                            id="passwordLength"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="12"
                            min="4"
                            max="50"
                            value="12"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipos de Caracteres</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" id="includeUppercase" class="mr-2" checked>
                                <span class="text-sm">Mayúsculas (A-Z)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="includeLowercase" class="mr-2" checked>
                                <span class="text-sm">Minúsculas (a-z)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="includeNumbers" class="mr-2" checked>
                                <span class="text-sm">Números (0-9)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="includeSymbols" class="mr-2" checked>
                                <span class="text-sm">Símbolos (!@#$%^&*)</span>
                            </label>
                        </div>
                    </div>
                </div>
                <button
                    id="generateBtn"
                    class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition-colors"
                >
                    Generar Contraseña
                </button>
            </div>

            <!-- Resultado -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Contraseña Generada</h2>
                <div class="flex items-center gap-4">
                    <input
                        type="text"
                        id="generatedPassword"
                        class="flex-grow p-3 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        readonly
                    >
                    <button
                        id="copyBtn"
                        class="px-4 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 transition-colors"
                    >
                        Copiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('generateBtn').addEventListener('click', generatePassword);
        document.getElementById('copyBtn').addEventListener('click', copyPassword);

        function generatePassword() {
            const length = parseInt(document.getElementById('passwordLength').value) || 12;
            const includeUppercase = document.getElementById('includeUppercase').checked;
            const includeLowercase = document.getElementById('includeLowercase').checked;
            const includeNumbers = document.getElementById('includeNumbers').checked;
            const includeSymbols = document.getElementById('includeSymbols').checked;

            let charset = '';
            if (includeUppercase) charset += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            if (includeLowercase) charset += 'abcdefghijklmnopqrstuvwxyz';
            if (includeNumbers) charset += '0123456789';
            if (includeSymbols) charset += '!@#$%^&*()_+-=[]{}|;:,.<>?';

            if (charset === '') {
                alert('Selecciona al menos un tipo de caracter.');
                return;
            }

            let password = '';
            for (let i = 0; i < length; i++) {
                password += charset.charAt(Math.floor(Math.random() * charset.length));
            }

            document.getElementById('generatedPassword').value = password;
        }

        function copyPassword() {
            const passwordField = document.getElementById('generatedPassword');
            passwordField.select();
            document.execCommand('copy');
            alert('Contraseña copiada al portapapeles!');
        }
    </script>
</body>
</html>
