<?php
require_once __DIR__ . '/../Models/Event.php';

class CalendarController
{
    private $eventModel;

    public function __construct()
    {
        $this->eventModel = new Event();
    }

    // Muestra el calendario del mes
    public function index()
    {
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');

        $events = $this->eventModel->getEventsByMonth($year, $month);

        require __DIR__ . '/../Views/calendar.php';
    }

    // Muestra el formulario para añadir o editar un evento
    public function form()
    {
        $event = null;
        $date = $_GET['date'] ?? date('Y-m-d');

        if (isset($_GET['id'])) {
            $event = $this->eventModel->getEventById($_GET['id']);
        }

        require __DIR__ . '/../Views/event_form.php';
    }

    // Guarda un evento (nuevo o actualizado)
    public function save()
    {
        if (isset($_POST['title'], $_POST['date'], $_POST['time'])) {
            $id = $_POST['id'] ?? null;
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $date = $_POST['date'];
            $time = $_POST['time'];

            if (empty($title) || empty($date) || empty($time)) {
                // Manejar error, quizás redirigir con un mensaje
                header('Location: index.php?action=calendar');
                exit;
            }

            if ($id) {
                // Actualizar evento existente
                $this->eventModel->update($id, $title, $description, $date, $time);
            } else {
                // Añadir nuevo evento
                $this->eventModel->add($title, $description, $date, $time);
            }
        }

        $month = date('m', strtotime($_POST['date']));
        $year = date('Y', strtotime($_POST['date']));
        header("Location: index.php?action=calendar&month=$month&year=$year");
        exit;
    }

    // Elimina un evento
    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->eventModel->delete($_GET['id']);
        }
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?action=calendar'));
        exit;
    }
}