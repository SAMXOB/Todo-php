<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($recipe['title']) ?> - Recetas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <a href="index.php?action=recipes" class="btn btn-outline-secondary mb-3">&laquo; Volver a la lista</a>
                <div class="card">
                    <img src="<?= htmlspecialchars($recipe['image_url'] ?: 'https://via.placeholder.com/800x400.png?text=Receta') ?>" class="card-img-top" alt="<?= htmlspecialchars($recipe['title']) ?>">
                    <div class="card-body">
                        <h1 class="card-title"><?= htmlspecialchars($recipe['title']) ?></h1>
                        <p class="text-muted">Categoría: <?= htmlspecialchars($recipe['category']) ?></p>
                        <p class="lead"><?= htmlspecialchars($recipe['description']) ?></p>
                        
                        <hr>

                        <h3>Ingredientes</h3>
                        <div class="p-3 bg-light rounded mb-4">
                            <?= nl2br(htmlspecialchars($recipe['ingredients'])) ?>
                        </div>

                        <h3>Instrucciones</h3>
                        <div class="p-3">
                            <?= nl2br(htmlspecialchars($recipe['instructions'])) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>