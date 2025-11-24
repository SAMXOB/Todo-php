<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Contraseñas Seguras</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Generador de Contraseñas Seguras</h1>

        <div class="card">
            <div class="card-body">
                <form action="index.php?action=password" method="POST">
                    <div class="mb-3">
                        <label for="length" class="form-label">Longitud de la Contraseña (4-128)</label>
                        <input type="number" class="form-control" id="length" name="length" min="4" max="128" value="<?= htmlspecialchars($length ?? 12) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Incluir Caracteres:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="use_lowercase" id="use_lowercase" <?= ($use_lowercase ?? false) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="use_lowercase">Letras Minúsculas (a-z)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="use_uppercase" id="use_uppercase" <?= ($use_uppercase ?? false) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="use_uppercase">Letras Mayúsculas (A-Z)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="use_numbers" id="use_numbers" <?= ($use_numbers ?? false) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="use_numbers">Números (0-9)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="use_symbols" id="use_symbols" <?= ($use_symbols ?? false) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="use_symbols">Símbolos (!@#$...)</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Generar Contraseña</button>
                </form>
            </div>
        </div>

        <?php if (!empty($password)): ?>
            <div class="alert alert-success mt-4">
                <h4>Tu Contraseña Segura:</h4>
                <div class="input-group">
                    <input type="text" class="form-control" value="<?= htmlspecialchars($password) ?>" readonly id="generatedPassword">
                    <button class="btn btn-outline-secondary" type="button" onclick="copyPassword()">Copiar</button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function copyPassword() {
            const passwordInput = document.getElementById('generatedPassword');
            passwordInput.select();
            passwordInput.setSelectionRange(0, 99999); // Para dispositivos móviles
            document.execCommand('copy');
            alert('Contraseña copiada al portapapeles');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>