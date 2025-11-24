<?php
require_once __DIR__ . '/../Models/Booking.php';

class BookingController
{
    private $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new Booking();
    }

    // Muestra el sistema de reservas
    public function index()
    {
        $selectedDate = $_GET['date'] ?? date('Y-m-d');
        $availableSlots = $this->bookingModel->getAvailableSlots($selectedDate);
        $bookings = $this->bookingModel->getAll();

        require __DIR__ . '/../Views/booking_system.php';
    }

    // Agrega una nueva reserva
    public function add()
    {
        if (isset($_POST['name'], $_POST['email'], $_POST['service'], $_POST['date'], $_POST['time'])) {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $datetime = $_POST['date'] . ' ' . $_POST['time'];

            if (!empty($name) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->bookingModel->add($name, $email, $_POST['service'], $datetime);
            }
        }
        header('Location: index.php?action=booking&date=' . $_POST['date']);
        exit;
    }

    // Cancela una reserva
    public function cancel()
    {
        if (isset($_GET['id'])) {
            $this->bookingModel->delete($_GET['id']);
        }
        header('Location: index.php?action=booking');
        exit;
    }
}