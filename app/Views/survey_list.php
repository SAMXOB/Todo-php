<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Encuestas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Encuestas Disponibles</h1>
            <a href="index.php?action=createSurvey" class="btn btn-primary">Crear Nueva Encuesta</a>
        </div>

        <?php if (empty($surveys)): ?>
            <div class="alert alert-info">No hay encuestas disponibles. ¡Sé el primero en crear una!</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($surveys as $survey): ?>
                    <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1"><?= htmlspecialchars($survey['title']) ?></h5>
                            <small><?= count($survey['questions']) ?> pregunta(s)</small>
                        </div>
                        <div>
                            <a href="index.php?action=respondSurvey&id=<?= $survey['id'] ?>" class="btn btn-success me-2">Responder</a>
                            <a href="index.php?action=surveyResults&id=<?= $survey['id'] ?>" class="btn btn-info">Ver Resultados</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>