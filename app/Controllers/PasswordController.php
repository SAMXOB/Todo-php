<?php

class PasswordController
{
    /**
     * Muestra el formulario del generador y la contraseña generada.
     */
    public function index()
    {
        // Opciones por defecto
        $length = $_POST['length'] ?? 12;
        $use_lowercase = isset($_POST['use_lowercase']);
        $use_uppercase = isset($_POST['use_uppercase']);
        $use_numbers = isset($_POST['use_numbers']);
        $use_symbols = isset($_POST['use_symbols']);

        // Si no se ha enviado el formulario, marcar todas las opciones por defecto
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $use_lowercase = $use_uppercase = $use_numbers = $use_symbols = true;
        }

        $password = '';
        $characterSet = '';

        if ($use_lowercase) $characterSet .= 'abcdefghijklmnopqrstuvwxyz';
        if ($use_uppercase) $characterSet .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        if ($use_numbers) $characterSet .= '0123456789';
        if ($use_symbols) $characterSet .= '!@#$%^&*()_+-=[]{}|;:,.<>?';

        if (!empty($characterSet)) {
            // Asegurarse de que la longitud sea un número razonable
            $length = max(4, min(intval($length), 128));
            
            // Mezclar el conjunto de caracteres y tomar la subcadena de la longitud deseada
            $password = substr(str_shuffle($characterSet), 0, $length);
        } else {
             // Si no se selecciona ningún tipo de caracter, no se genera contraseña
             if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $password = 'Selecciona al menos un tipo de caracter.';
             }
        }

        // Carga la vista y le pasa los datos
        require_once __DIR__ . '/../Views/password_generator.php';
    }
}