<?php
require_once __DIR__ . '/../Models/Expense.php';

class ExpenseController
{
    private $expenseModel;

    public function __construct()
    {
        $this->expenseModel = new Expense();
    }

    // Muestra la lista de gastos, el formulario y el resumen
    public function index()
    {
        $expenses = $this->expenseModel->getAll();
        $summary = $this->expenseModel->getMonthlySummary();
        require __DIR__ . '/../Views/expense_manager.php';
    }

    // Agrega un nuevo gasto
    public function add()
    {
        if (isset($_POST['description']) && isset($_POST['amount']) && isset($_POST['category']) && isset($_POST['date'])) {
            $description = trim($_POST['description']);
            $amount = $_POST['amount'];
            $category = $_POST['category'];
            $date = $_POST['date'];

            if (!empty($description) && is_numeric($amount) && $amount > 0 && !empty($category) && !empty($date)) {
                $this->expenseModel->add($description, $amount, $category, $date);
            }
        }
        header('Location: index.php?action=expense');
        exit;
    }

    // Elimina un gasto
    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->expenseModel->delete($_GET['id']);
        }
        header('Location: index.php?action=expense');
        exit;
    }
}