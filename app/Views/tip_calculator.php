<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Propinas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Calculadora de Propinas</h1>

        <div class="card">
            <div class="card-body">
                <form action="index.php?action=tip" method="POST">
                    <div class="mb-3">
                        <label for="total" class="form-label">Monto Total de la Cuenta</label>
                        <input type="number" step="0.01" class="form-control" id="total" name="total" required value="<?= htmlspecialchars($total ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="percentage" class="form-label">Porcentaje de Propina</label>
                        <select class="form-select" id="percentage" name="percentage">
                            <option value="10" <?= ($percentage ?? 15) == 10 ? 'selected' : '' ?>>10%</option>
                            <option value="15" <?= ($percentage ?? 15) == 15 ? 'selected' : '' ?>>15%</option>
                            <option value="20" <?= ($percentage ?? 15) == 20 ? 'selected' : '' ?>>20%</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Calcular</button>
                </form>
            </div>
        </div>

        <?php if (isset($tip) && isset($totalWithTip)): ?>
            <div class="alert alert-success mt-4">
                <h4>Resultados:</h4>
                <p>Propina a dejar: <strong>$<?= number_format($tip, 2) ?></strong></p>
                <p>Monto Total (con propina): <strong>$<?= number_format($totalWithTip, 2) ?></strong></p>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>