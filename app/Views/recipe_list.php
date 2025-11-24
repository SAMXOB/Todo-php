<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Recetas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Recetas de Cocina</h1>
            <a href="index.php?action=recipeForm" class="btn btn-primary">Añadir Nueva Receta</a>
        </div>

        <!-- Filtros y Búsqueda -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="index.php">
                    <input type="hidden" name="action" value="recipes">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="search" placeholder="Buscar por título, ingrediente..." value="<?= htmlspecialchars($searchTerm) ?>">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="category">
                                <option value="all">Todas las categorías</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= $selectedCategory == $cat ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-secondary w-100">Filtrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Recetas -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if (empty($recipes)): ?>
                <div class="col-12">
                    <div class="alert alert-info">No se encontraron recetas. ¡Sé el primero en añadir una!</div>
                </div>
            <?php else: ?>
                <?php foreach ($recipes as $recipe): ?>
                    <div class="col">
                        <div class="card h-100">
                            <img src="<?= htmlspecialchars($recipe['image_url'] ?: 'https://via.placeholder.com/400x250.png?text=Receta') ?>" class="card-img-top" alt="<?= htmlspecialchars($recipe['title']) ?>" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($recipe['title']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars(substr($recipe['description'], 0, 100)) ?>...</p>
                                <a href="index.php?action=showRecipe&id=<?= $recipe['id'] ?>" class="btn btn-primary">Ver Receta</a>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">Categoría: <?= htmlspecialchars($recipe['category']) ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>