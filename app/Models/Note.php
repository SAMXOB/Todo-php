<?php

class Note
{
    private $dataFile;
    private $notes;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/notes.json';
        if (!file_exists($this->dataFile)) {
            if (!is_dir(__DIR__ . '/../../data')) {
                mkdir(__DIR__ . '/../../data', 0777, true);
            }
            file_put_contents($this->dataFile, json_encode([]));
        }
        $this->notes = json_decode(file_get_contents($this->dataFile), true);
    }

    private function save()
    {
        file_put_contents($this->dataFile, json_encode($this->notes, JSON_PRETTY_PRINT));
    }

    public function getAll()
    {
        // Ordenar por fecha de creación (o por ID, que es similar a la creación)
        usort($this->notes, function ($a, $b) {
            return strcmp($b['id'], $a['id']); // Orden descendente por ID
        });
        return $this->notes;
    }

    public function add($title, $content, $category)
    {
        $newNote = [
            'id' => uniqid(),
            'title' => $title,
            'content' => $content,
            'category' => $category,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->notes[] = $newNote;
        $this->save();
    }

    public function delete($id)
    {
        $this->notes = array_filter($this->notes, function ($note) use ($id) {
            return $note['id'] !== $id;
        });
        $this->save();
    }

    public function getFilteredNotes($searchTerm = null, $category = null)
    {
        $filteredNotes = $this->getAll(); // Start with all notes, already sorted

        if (!empty($searchTerm)) {
            $searchTerm = strtolower($searchTerm);
            $filteredNotes = array_filter($filteredNotes, function ($note) use ($searchTerm) {
                return (strpos(strtolower($note['title']), $searchTerm) !== false ||
                        strpos(strtolower($note['content']), $searchTerm) !== false);
            });
        }

        if (!empty($category) && $category !== 'all') {
            $filteredNotes = array_filter($filteredNotes, function ($note) use ($category) {
                return $note['category'] === $category;
            });
        }

        return $filteredNotes;
    }

    public function getCategories() {
        $categories = [];
        foreach ($this->notes as $note) {
            $categories[$note['category']] = $note['category']; // Use associative array to ensure uniqueness
        }
        ksort($categories); // Sort categories alphabetically
        return array_values($categories); // Return as indexed array
    }
}