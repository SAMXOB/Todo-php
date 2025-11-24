<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Lista de Tareas - MVC PHP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4 text-center">Lista de Tareas</h1>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="post" action="index.php?action=add" class="d-flex">
                    <input type="text" name="title" class="form-control me-2" placeholder="Escribe una nueva tarea..." required />
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </form>
            </div>
        </div>

        <div class="card mt-4 shadow-sm">
            <?php if (empty($tasks)) : ?>
                <div class="card-body">
                    <p class="text-center text-muted mb-0">¡Felicidades! No tienes tareas pendientes.</p>
                </div>
            <?php else : ?>
                <ul class="list-group list-group-flush">
                <?php foreach ($tasks as $task) : ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="<?php echo $task['completed'] ? 'text-muted text-decoration-line-through' : ''; ?>">
                            <?php echo htmlspecialchars($task['title']); ?>
                        </span>
                        <div class="actions">
                            <a href="index.php?action=toggle&id=<?php echo $task['id']; ?>" class="btn btn-sm <?php echo $task['completed'] ? 'btn-secondary' : 'btn-success'; ?>"><?php echo $task['completed'] ? 'Desmarcar' : 'Completar'; ?></a>
                            <a href="index.php?action=delete&id=<?php echo $task['id']; ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar esta tarea?');" class="btn btn-sm btn-danger">Eliminar</a>
                        </div>
                    </li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
