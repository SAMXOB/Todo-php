<?php

class Expense
{
    private $dataFile;
    private $expenses;

    public function __construct()
    {
        $this->dataFile = __DIR__ . '/../../data/expenses.json';
        if (!file_exists($this->dataFile)) {
            // Crear el directorio si no existe
            if (!is_dir(__DIR__ . '/../../data')) {
                mkdir(__DIR__ . '/../../data', 0777, true);
            }
            file_put_contents($this->dataFile, json_encode([]));
        }
        $this->expenses = json_decode(file_get_contents($this->dataFile), true);
    }

    private function save()
    {
        file_put_contents($this->dataFile, json_encode($this->expenses, JSON_PRETTY_PRINT));
    }

    public function getAll()
    {
        // Ordenar por fecha descendente
        usort($this->expenses, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        return $this->expenses;
    }

    public function add($description, $amount, $category, $date)
    {
        $newExpense = [
            'id' => uniqid(),
            'description' => $description,
            'amount' => floatval($amount),
            'category' => $category,
            'date' => $date
        ];
        $this->expenses[] = $newExpense;
        $this->save();
    }

    public function delete($id)
    {
        $this->expenses = array_filter($this->expenses, function ($expense) use ($id) {
            return $expense['id'] !== $id;
        });
        $this->save();
    }

    public function getMonthlySummary()
    {
        $summary = [];
        $currentMonth = date('Y-m');

        foreach ($this->expenses as $expense) {
            if (strpos($expense['date'], $currentMonth) === 0) {
                $category = $expense['category'];
                if (!isset($summary[$category])) {
                    $summary[$category] = 0;
                }
                $summary[$category] += $expense['amount'];
            }
        }
        
        arsort($summary); // Ordenar de mayor a menor gasto
        return $summary;
    }
}