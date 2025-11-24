<?php
require_once __DIR__ . '/../Models/MemoryGame.php';

class GameController
{
    private $gameModel;

    public function __construct()
    {
        $this->gameModel = new MemoryGame();
    }

    // Muestra el juego de memoria
    public function index()
    {
        $difficulty = $_GET['difficulty'] ?? 'easy';
        $cards = $this->gameModel->generateBoard($difficulty);

        require __DIR__ . '/../Views/memory_game.php';
    }
}