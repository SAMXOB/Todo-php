<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Nueva Receta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Añadir Nueva Receta</h3>
                    </div>
                    <div class="card-body">
                        <form action="index.php?action=saveRecipe" method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Título de la Receta</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción Corta</label>
                                <input type="text" class="form-control" id="description" name="description">
                            </div>
                            <div class="mb-3">
                                <label for="image_url" class="form-label">URL de la Imagen (Opcional)</label>
                                <input type="url" class="form-control" id="image_url" name="image_url" placeholder="https://ejemplo.com/imagen.jpg">
                            </div>
                            <div class="mb-3">
                                <label for="category" class="form-label">Categoría</label>
                                <input type="text" class="form-control" id="category" name="category" placeholder="Ej: Postre, Plato Principal, Sopa" required>
                            </div>
                            <div class="mb-3">
                                <label for="ingredients" class="form-label">Ingredientes (uno por línea)</label>
                                <textarea class="form-control" id="ingredients" name="ingredients" rows="6" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="instructions" class="form-label">Instrucciones</label>
                                <textarea class="form-control" id="instructions" name="instructions" rows="8" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar Receta</button>
                            <a href="index.php?action=recipes" class="btn btn-secondary">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>