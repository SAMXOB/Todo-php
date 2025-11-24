<?php
require_once __DIR__ . '/../Models/Note.php';

class NoteController
{
    private $noteModel;

    public function __construct()
    {
        $this->noteModel = new Note();
    }

    // Muestra la lista de notas, el formulario y las opciones de búsqueda/filtro
    public function index()
    {
        $searchTerm = $_GET['search'] ?? '';
        $selectedCategory = $_GET['category'] ?? 'all';

        $notes = $this->noteModel->getFilteredNotes($searchTerm, $selectedCategory);
        $categories = $this->noteModel->getCategories(); // Obtener todas las categorías existentes

        require __DIR__ . '/../Views/note_manager.php';
    }

    // Agrega una nueva nota
    public function add()
    {
        if (isset($_POST['title']) && isset($_POST['content']) && isset($_POST['category'])) {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $category = trim($_POST['category']);

            if (!empty($title) && !empty($content) && !empty($category)) {
                $this->noteModel->add($title, $content, $category);
            }
        }
        header('Location: index.php?action=notes');
        exit;
    }

    // Elimina una nota
    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->noteModel->delete($_GET['id']);
        }
        header('Location: index.php?action=notes');
        exit;
    }
}