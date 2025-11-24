<?php
require_once __DIR__ . '/../Models/Recipe.php';

class RecipeController
{
    private $recipeModel;

    public function __construct()
    {
        $this->recipeModel = new Recipe();
    }

    // Muestra la lista de recetas con filtros
    public function index()
    {
        $searchTerm = $_GET['search'] ?? '';
        $selectedCategory = $_GET['category'] ?? 'all';

        $recipes = $this->recipeModel->getFilteredRecipes($searchTerm, $selectedCategory);
        $categories = $this->recipeModel->getCategories();

        require __DIR__ . '/../Views/recipe_list.php';
    }

    // Muestra el detalle de una receta
    public function show()
    {
        $recipe = null;
        if (isset($_GET['id'])) {
            $recipe = $this->recipeModel->getRecipeById($_GET['id']);
        }
        
        if (!$recipe) {
            // Opcional: mostrar una página de error 404
            header("Location: index.php?action=recipes");
            exit;
        }

        require __DIR__ . '/../Views/recipe_detail.php';
    }

    // Muestra el formulario para añadir una receta
    public function form()
    {
        require __DIR__ . '/../Views/recipe_form.php';
    }

    // Guarda una nueva receta
    public function save()
    {
        if (isset($_POST['title'], $_POST['ingredients'], $_POST['instructions'], $_POST['category'])) {
            $this->recipeModel->add(
                $_POST['title'], $_POST['description'], $_POST['ingredients'],
                $_POST['instructions'], $_POST['category'], $_POST['image_url']
            );
        }
        header('Location: index.php?action=recipes');
        exit;
    }
}