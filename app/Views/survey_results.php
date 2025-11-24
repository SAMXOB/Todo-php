<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados: <?= htmlspecialchars($survey['title']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="mb-4">Resultados: <?= htmlspecialchars($survey['title']) ?></h1>
            <a href="index.php?action=surveys" class="btn btn-outline-secondary">&laquo; Volver a Encuestas</a>
        </div>

        <?php foreach ($survey['questions'] as $question): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5><?= htmlspecialchars($question['text']) ?></h5>
                </div>
                <div class="card-body">
                    <?php
                        $questionResults = $results[$question['id']];
                        $totalVotes = $questionResults['total_votes'];
                        unset($questionResults['total_votes']);
                    ?>
                    <?php if ($totalVotes == 0): ?>
                        <p class="text-muted">Aún no hay respuestas para esta pregunta.</p>
                    <?php else: ?>
                        <?php foreach ($questionResults as $option => $votes): ?>
                            <div class="mb-2">
                                <strong><?= htmlspecialchars($option) ?></strong>
                                <span class="float-end"><?= $votes ?> voto(s) (<?= round(($votes / $totalVotes) * 100) ?>%)</span>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar" role="progressbar" style="width: <?= ($votes / $totalVotes) * 100 ?>%;" aria-valuenow="<?= ($votes / $totalVotes) * 100 ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="card-footer text-muted">
                    Total de votos para esta pregunta: <?= $totalVotes ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>