<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Gastos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Gestor de Gastos</h1>

        <div class="row">
            <!-- Columna del Formulario y Resumen -->
            <div class="col-lg-4">
                <!-- Formulario para agregar gastos -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Registrar Gasto</h5>
                    </div>
                    <div class="card-body">
                        <form action="index.php?action=addExpense" method="POST">
                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción</label>
                                <input type="text" class="form-control" id="description" name="description" required>
                            </div>
                            <div class="mb-3">
                                <label for="amount" class="form-label">Monto (€)</label>
                                <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
                            </div>
                            <div class="mb-3">
                                <label for="category" class="form-label">Categoría</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="Comida">Comida</option>
                                    <option value="Transporte">Transporte</option>
                                    <option value="Vivienda">Vivienda</option>
                                    <option value="Ocio">Ocio</option>
                                    <option value="Salud">Salud</option>
                                    <option value="Otros">Otros</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="date" class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="date" name="date" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Agregar Gasto</button>
                        </form>
                    </div>
                </div>

                <!-- Resumen Mensual -->
                <div class="card">
                    <div class="card-header">
                        <h5>Resumen de Gastos (<?= date('F Y') ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($summary)): ?>
                            <p class="text-muted">No hay gastos este mes.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php $total = 0; ?>
                                <?php foreach ($summary as $category => $amount): ?>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><?= htmlspecialchars($category) ?></span>
                                        <strong>€<?= number_format($amount, 2) ?></strong>
                                    </li>
                                    <?php $total += $amount; ?>
                                <?php endforeach; ?>
                                <li class="list-group-item d-flex justify-content-between bg-light">
                                    <strong>Total Mensual</strong>
                                    <strong>€<?= number_format($total, 2) ?></strong>
                                </li>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Columna de la Lista de Gastos -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Historial de Gastos</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php if (empty($expenses)): ?>
                            <li class="list-group-item text-muted">No hay gastos registrados.</li>
                        <?php else: ?>
                            <?php foreach ($expenses as $expense): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($expense['description']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($expense['category']) ?> - <?= date('d/m/Y', strtotime($expense['date'])) ?></small>
                                    </div>
                                    <div>
                                        <span class="badge bg-secondary me-3">€<?= number_format($expense['amount'], 2) ?></span>
                                        <a href="index.php?action=deleteExpense&id=<?= $expense['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este gasto?');">&times;</a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>