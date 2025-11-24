<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Notas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Gestor de Notas</h1>

        <div class="row">
            <!-- Columna para añadir nueva nota -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Añadir Nueva Nota</h5>
                    </div>
                    <div class="card-body">
                        <form action="index.php?action=addNote" method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Título</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Contenido</label>
                                <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="category" class="form-label">Categoría</label>
                                <input type="text" class="form-control" id="category" name="category" list="noteCategories" placeholder="Ej: Personal, Trabajo, Ideas" required>
                                <datalist id="noteCategories">
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= htmlspecialchars($cat) ?>">
                                    <?php endforeach; ?>
                                </datalist>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Guardar Nota</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna para la lista de notas y filtros -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Tus Notas</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="index.php" class="mb-3">
                            <input type="hidden" name="action" value="notes">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="search" placeholder="Buscar por título o contenido..." value="<?= htmlspecialchars($searchTerm) ?>">
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="category" onchange="this.form.submit()">
                                        <option value="all" <?= $selectedCategory == 'all' ? 'selected' : '' ?>>Todas las Categorías</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= htmlspecialchars($cat) ?>" <?= $selectedCategory == $cat ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cat) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-outline-secondary w-100">Buscar</button>
                                </div>
                            </div>
                        </form>

                        <?php if (empty($notes)): ?>
                            <div class="alert alert-info text-center mt-3" role="alert">
                                No hay notas que coincidan con tu búsqueda o filtro.
                            </div>
                        <?php else: ?>
                            <div class="row row-cols-1 g-3">
                                <?php foreach ($notes as $note): ?>
                                    <div class="col">
                                        <div class="card h-100 shadow-sm">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= htmlspecialchars($note['title']) ?></h5>
                                                <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($note['category']) ?></h6>
                                                <p class="card-text"><?= nl2br(htmlspecialchars(substr($note['content'], 0, 200))) ?><?= strlen($note['content']) > 200 ? '...' : '' ?></p>
                                                <small class="text-muted">Creada: <?= date('d/m/Y H:i', strtotime($note['created_at'])) ?></small>
                                            </div>
                                            <div class="card-footer text-end">
                                                <!-- Podríamos añadir un botón para "Ver más" o "Editar" aquí -->
                                                <a href="index.php?action=deleteNote&id=<?= $note['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar esta nota?');">Eliminar</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>