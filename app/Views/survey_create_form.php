<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Nueva Encuesta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Crear Nueva Encuesta</h3>
                    </div>
                    <div class="card-body">
                        <form action="index.php?action=saveSurvey" method="POST">
                            <div class="mb-3">
                                <label for="title" class="form-label">Título de la Encuesta</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>

                            <hr>

                            <div id="questions-container">
                                <!-- Las preguntas se añadirán aquí con JS -->
                            </div>

                            <button type="button" id="add-question" class="btn btn-secondary mt-2">Añadir Pregunta</button>
                            <hr>
                            <button type="submit" class="btn btn-primary">Guardar Encuesta</button>
                            <a href="index.php?action=surveys" class="btn btn-light">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('add-question').addEventListener('click', () => {
            const container = document.getElementById('questions-container');
            const questionIndex = container.children.length;
            const questionHtml = `
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label">Pregunta ${questionIndex + 1}</label>
                            <input type="text" name="questions[${questionIndex}][text]" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Opciones (separadas por comas)</label>
                            <input type="text" name="questions[${questionIndex}][options]" class="form-control" required>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', questionHtml);
        });
    </script>
</body>
</html>