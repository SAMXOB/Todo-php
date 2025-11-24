<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reservas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Sistema de Reservas</h1>

        <div class="row">
            <!-- Columna para hacer la reserva -->
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h5>Hacer una Reserva</h5>
                    </div>
                    <div class="card-body">
                        <!-- Selector de Fecha -->
                        <form method="GET" action="index.php">
                            <input type="hidden" name="action" value="booking">
                            <div class="mb-3">
                                <label for="date" class="form-label">Selecciona una fecha para ver disponibilidad:</label>
                                <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($selectedDate) ?>" onchange="this.form.submit()" min="<?= date('Y-m-d') ?>">
                            </div>
                        </form>

                        <!-- Formulario de Reserva -->
                        <form action="index.php?action=addBooking" method="POST">
                            <input type="hidden" name="date" value="<?= htmlspecialchars($selectedDate) ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="service" class="form-label">Servicio</label>
                                <select class="form-select" id="service" name="service" required>
                                    <option value="Corte de Pelo">Corte de Pelo</option>
                                    <option value="Manicura">Manicura</option>
                                    <option value="Masaje Relajante">Masaje Relajante</option>
                                    <option value="Consulta General">Consulta General</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="time" class="form-label">Horario Disponible para el <?= date('d/m/Y', strtotime($selectedDate)) ?></label>
                                <?php if (empty($availableSlots)): ?>
                                    <div class="alert alert-warning">No hay horarios disponibles para esta fecha.</div>
                                <?php else: ?>
                                    <select class="form-select" id="time" name="time" required>
                                        <?php foreach ($availableSlots as $slot): ?>
                                            <option value="<?= $slot ?>"><?= $slot ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" <?= empty($availableSlots) ? 'disabled' : '' ?>>Confirmar Reserva</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna para ver las reservas existentes -->
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h5>Próximas Citas Confirmadas</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php if (empty($bookings)): ?>
                            <li class="list-group-item text-muted">No hay reservas confirmadas.</li>
                        <?php else: ?>
                            <?php foreach ($bookings as $booking): ?>
                                <?php if (strtotime($booking['datetime']) >= time()): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= htmlspecialchars($booking['service']) ?></strong> - <?= htmlspecialchars($booking['name']) ?><br>
                                        <small class="text-muted"><?= date('d/m/Y \a \l\a\s H:i', strtotime($booking['datetime'])) ?></small>
                                    </div>
                                    <a href="index.php?action=cancelBooking&id=<?= $booking['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Seguro que quieres cancelar esta reserva?');">Cancelar</a>
                                </li>
                                <?php endif; ?>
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