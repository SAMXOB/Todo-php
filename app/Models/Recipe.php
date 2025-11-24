<?php

class Recipe
{
    private $dataFile;
    private $recipes;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/recipes.json';
        if (!file_exists($this->dataFile)) {
            if (!is_dir(__DIR__ . '/../../data')) {
                mkdir(__DIR__ . '/../../data', 0777, true);
            }
            file_put_contents($this->dataFile, json_encode([]));
        }
        $this->recipes = json_decode(file_get_contents($this->dataFile), true);
    }

    private function save()
    {
        file_put_contents($this->dataFile, json_encode(array_values($this->recipes), JSON_PRETTY_PRINT));
    }

    public function getAll()
    {
        return $this->recipes;
    }

    public function getRecipeById($id)
    {
        foreach ($this->recipes as $recipe) {
            if ($recipe['id'] === $id) {
                return $recipe;
            }
        }
        return null;
    }

    public function add($title, $description, $ingredients, $instructions, $category, $imageUrl)
    {
        $this->recipes[] = [
            'id' => uniqid(),
            'title' => $title,
            'description' => $description,
            'ingredients' => $ingredients,
            'instructions' => $instructions,
            'category' => $category,
            'image_url' => $imageUrl
        ];
        $this->save();
    }

    public function delete($id)
    {
        $this->recipes = array_filter($this->recipes, fn($r) => $r['id'] !== $id);
        $this->save();
    }

    public function getFilteredRecipes($searchTerm = null, $category = null)
    {
        $filtered = $this->getAll();

        if (!empty($searchTerm)) {
            $searchTerm = strtolower($searchTerm);
            $filtered = array_filter($filtered, function ($recipe) use ($searchTerm) {
                return (strpos(strtolower($recipe['title']), $searchTerm) !== false ||
                        strpos(strtolower($recipe['description']), $searchTerm) !== false ||
                        strpos(strtolower($recipe['ingredients']), $searchTerm) !== false);
            });
        }

        if (!empty($category) && $category !== 'all') {
            $filtered = array_filter($filtered, function ($recipe) use ($category) {
                return $recipe['category'] === $category;
            });
        }

        return $filtered;
    }

    public function getCategories()
    {
        $categories = [];
        foreach ($this->recipes as $recipe) {
            $categories[$recipe['category']] = $recipe['category'];
        }
        ksort($categories);
        return array_values($categories);
    }
}