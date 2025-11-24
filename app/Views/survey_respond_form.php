<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responder Encuesta: <?= htmlspecialchars($survey['title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="mb-4"><?= htmlspecialchars($survey['title']) ?></h1>
                <form action="index.php?action=submitResponse" method="POST">
                    <input type="hidden" name="survey_id" value="<?= $survey['id'] ?>">

                    <?php foreach ($survey['questions'] as $index => $question): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5><?= htmlspecialchars($question['text']) ?></h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($question['options'] as $option): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="answers[<?= $question['id'] ?>]" id="q<?= $index ?>_opt_<?= htmlspecialchars($option) ?>" value="<?= htmlspecialchars($option) ?>" required>
                                        <label class="form-check-label" for="q<?= $index ?>_opt_<?= htmlspecialchars($option) ?>">
                                            <?= htmlspecialchars($option) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" class="btn btn-primary btn-lg">Enviar Respuestas</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>