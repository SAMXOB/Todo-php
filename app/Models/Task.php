<?php
class Task
{
    private $dataFile;

    public function __construct()
    {
        // Set data file path (inside app directory)
        $this->dataFile = __DIR__ . '/../data/tasks.json';

        // Ensure the data directory and file exist
        if (!file_exists(dirname($this->dataFile))) {
            mkdir(dirname($this->dataFile), 0777, true);
        }
        if (!file_exists($this->dataFile)) {
            file_put_contents($this->dataFile, json_encode([]));
        }
    }

    // Load all tasks from JSON file
    public function getAll()
    {
        $json = file_get_contents($this->dataFile);
        $tasks = json_decode($json, true);
        if (!is_array($tasks)) {
            $tasks = [];
        }
        return $tasks;
    }

    // Save all tasks to JSON file
    private function saveAll($tasks)
    {
        file_put_contents($this->dataFile, json_encode($tasks, JSON_PRETTY_PRINT));
    }

    // Add a new task with given title
    public function add($title)
    {
        $tasks = $this->getAll();
        $newTask = [
            'id' => uniqid(),
            'title' => $title,
            'completed' => false
        ];
        $tasks[] = $newTask;
        $this->saveAll($tasks);
    }

    // Delete task by id
    public function delete($id)
    {
        $tasks = $this->getAll();
        $tasks = array_filter($tasks, function ($task) use ($id) {
            return $task['id'] !== $id;
        });
        // Reindex array
        $tasks = array_values($tasks);
        $this->saveAll($tasks);
    }

    // Toggle completed state by id
    public function toggleCompleted($id)
    {
        $tasks = $this->getAll();
        foreach ($tasks as &$task) {
            if ($task['id'] === $id) {
                $task['completed'] = !$task['completed'];
                break;
            }
        }
        $this->saveAll($tasks);
    }
}
?>
