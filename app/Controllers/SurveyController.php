<?php
require_once __DIR__ . '/../Models/Survey.php';

class SurveyController
{
    private $surveyModel;

    public function __construct()
    {
        $this->surveyModel = new Survey();
    }

    // Muestra la lista de todas las encuestas
    public function index()
    {
        $surveys = $this->surveyModel->getAllSurveys();
        require __DIR__ . '/../Views/survey_list.php';
    }

    // Muestra el formulario para crear una nueva encuesta
    public function create()
    {
        require __DIR__ . '/../Views/survey_create_form.php';
    }

    // Guarda la nueva encuesta
    public function save()
    {
        if (isset($_POST['title'], $_POST['questions'])) {
            $this->surveyModel->addSurvey($_POST['title'], $_POST['questions']);
        }
        header('Location: index.php?action=surveys');
        exit;
    }

    // Muestra una encuesta para que el usuario la responda
    public function respond()
    {
        $survey = $this->surveyModel->getSurveyById($_GET['id']);
        if (!$survey) {
            header('Location: index.php?action=surveys');
            exit;
        }
        require __DIR__ . '/../Views/survey_respond_form.php';
    }

    // Guarda las respuestas de un usuario
    public function submitResponse()
    {
        if (isset($_POST['survey_id'], $_POST['answers'])) {
            $this->surveyModel->addResponse($_POST['survey_id'], $_POST['answers']);
        }
        // Redirigir a la página de resultados de esa encuesta
        header('Location: index.php?action=surveyResults&id=' . $_POST['survey_id']);
        exit;
    }

    // Muestra los resultados de una encuesta
    public function results()
    {
        $survey = $this->surveyModel->getSurveyById($_GET['id']);
        if (!$survey) {
            header('Location: index.php?action=surveys');
            exit;
        }
        $results = $this->surveyModel->getResults($_GET['id']);
        require __DIR__ . '/../Views/survey_results.php';
    }
}