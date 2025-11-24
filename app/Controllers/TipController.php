<?php

class TipController
{
    /**
     * Muestra el formulario de la calculadora y el resultado si los datos son enviados.
     */
    public function index()
    {
        $total = $_POST['total'] ?? null;
        $percentage = $_POST['percentage'] ?? 15; // Porcentaje por defecto

        $tip = null;
        $totalWithTip = null;

        if ($total !== null && is_numeric($total) && is_numeric($percentage)) {
            $total = floatval($total);
            $percentage = intval($percentage);

            $tip = $total * ($percentage / 100);
            $totalWithTip = $total + $tip;
        }

        // Carga la vista y le pasa los datos
        require_once __DIR__ . '/../Views/tip_calculator.php';
    }
}