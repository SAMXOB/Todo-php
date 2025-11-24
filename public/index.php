<?php
require_once __DIR__ . '/../app/Controllers/TaskController.php';
require_once __DIR__ . '/../app/Controllers/TipController.php';
require_once __DIR__ . '/../app/Controllers/PasswordController.php';
require_once __DIR__ . '/../app/Controllers/ExpenseController.php';
require_once __DIR__ . '/../app/Controllers/BookingController.php';
require_once __DIR__ . '/../app/Controllers/NoteController.php';
require_once __DIR__ . '/../app/Controllers/CalendarController.php';
require_once __DIR__ . '/../app/Controllers/RecipeController.php';
require_once __DIR__ . '/../app/Controllers/GameController.php';
require_once __DIR__ . '/../app/Controllers/SurveyController.php';

$action = $_GET['action'] ?? 'index';

switch ($action) {
    // Rutas para la Calculadora de Propinas
    case 'tip':
        $controller = new TipController();
        $controller->index();
        break;

    case 'password':
        $controller = new PasswordController();
        $controller->index();
        break;

    // Rutas para el Gestor de Gastos
    case 'expense':
        $controller = new ExpenseController();
        $controller->index();
        break;
    case 'addExpense':
        $controller = new ExpenseController();
        $controller->add();
        break;
    case 'deleteExpense':
        $controller = new ExpenseController();
        $controller->delete();
        break;

    // Rutas para el Sistema de Reservas
    case 'booking':
        $controller = new BookingController();
        $controller->index();
        break;
    case 'addBooking':
        $controller = new BookingController();
        $controller->add();
        break;
    case 'cancelBooking':
        $controller = new BookingController();
        $controller->cancel();
        break;

    // Rutas para el Gestor de Notas
    case 'notes':
        $controller = new NoteController();
        $controller->index();
        break;
    case 'addNote':
        $controller = new NoteController();
        $controller->add();
        break;
    case 'deleteNote':
        $controller = new NoteController();
        $controller->delete();
        break;

    // Rutas para el Calendario de Eventos
    case 'calendar':
        $controller = new CalendarController();
        $controller->index();
        break;
    case 'eventForm':
        $controller = new CalendarController();
        $controller->form();
        break;
    case 'saveEvent':
        $controller = new CalendarController();
        $controller->save();
        break;
    case 'deleteEvent':
        $controller = new CalendarController();
        $controller->delete();
        break;

    // Rutas para la Plataforma de Recetas
    case 'recipes':
        $controller = new RecipeController();
        $controller->index();
        break;
    case 'showRecipe':
        $controller = new RecipeController();
        $controller->show();
        break;
    case 'recipeForm':
        $controller = new RecipeController();
        $controller->form();
        break;
    case 'saveRecipe':
        $controller = new RecipeController();
        $controller->save();
        break;

    // Rutas para el Juego de Memoria
    case 'memoryGame':
        $controller = new GameController();
        $controller->index();
        break;

    // Rutas para la Plataforma de Encuestas
    case 'surveys':
        $controller = new SurveyController();
        $controller->index();
        break;
    case 'createSurvey':
        $controller = new SurveyController();
        $controller->create();
        break;
    case 'saveSurvey':
        $controller = new SurveyController();
        $controller->save();
        break;
    case 'respondSurvey':
        $controller = new SurveyController();
        $controller->respond();
        break;
    case 'submitResponse':
        $controller = new SurveyController();
        $controller->submitResponse();
        break;
    case 'surveyResults':
        $controller = new SurveyController();
        $controller->results();
        break;

    // Rutas para la Lista de Tareas (Todo)
    case 'add':
        $controller = new TaskController();
        $controller->add();
        break;
    case 'delete':
        $controller = new TaskController();
        $controller->delete();
        break;
    case 'toggle':
        $controller = new TaskController();
        $controller->toggle();
        break;
    case 'index':
    default:
        $controller = new TaskController();
        $controller->index();
        break;
}
?>
