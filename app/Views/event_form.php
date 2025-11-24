<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($event) ? 'Editar' : 'Añadir' ?> Evento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3><?= isset($event) ? 'Editar' : 'Añadir' ?> Evento</h3>
                    </div>
                    <div class="card-body">
                        <form action="index.php?action=saveEvent" method="POST">
                            <?php if (isset($event)): ?>
                                <input type="hidden" name="id" value="<?= $event['id'] ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="title" class="form-label">Título del Evento</label>
                                <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($event['title'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción (Opcional)</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-7 mb-3">
                                    <label for="date" class="form-label">Fecha</label>
                                    <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($event['date'] ?? $date) ?>" required>
                                </div>
                                <div class="col-md-5 mb-3">
                                    <label for="time" class="form-label">Hora</label>
                                    <input type="time" class="form-control" id="time" name="time" value="<?= htmlspecialchars($event['time'] ?? '') ?>" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar Evento</button>
                            <a href="index.php?action=calendar" class="btn btn-secondary">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>