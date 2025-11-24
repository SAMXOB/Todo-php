<?php
require_once __DIR__ . '/../Models/Task.php';

class TaskController
{
    private $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    // Mostrar lista de tareas
    public function index()
    {
        $tasks = $this->taskModel->getAll();
        require __DIR__ . '/../Views/list.php';
    }

    // Agregar nueva tarea desde POST
    public function add()
    {
        if (isset($_POST['title']) && !empty(trim($_POST['title']))) {
            $title = trim($_POST['title']);
            $this->taskModel->add($title);
        }
        header('Location: index.php');
        exit;
    }

    // Eliminar tarea por id GET
    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->taskModel->delete($_GET['id']);
        }
        header('Location: index.php');
        exit;
    }

    // Alternar completado por id GET
    public function toggle()
    {
        if (isset($_GET['id'])) {
            $this->taskModel->toggleCompleted($_GET['id']);
        }
        header('Location: index.php');
        exit;
    }
}
?>
