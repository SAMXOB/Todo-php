<?php

class MemoryGame
{
    /**
     * Genera un tablero de juego aleatorio.
     * @param string $difficulty 'easy' (4x4), 'medium' (4x5), 'hard' (4x6)
     * @return array El array de cartas desordenadas.
     */
    public function generateBoard($difficulty = 'easy')
    {
        // Iconos de Bootstrap para las cartas
        $icons = [
            'bi-apple', 'bi-balloon', 'bi-bicycle', 'bi-book', 'bi-briefcase',
            'bi-brightness-high', 'bi-bug', 'bi-camera', 'bi-cloud-drizzle',
            'bi-cup-straw', 'bi-emoji-smile', 'bi-flag', 'bi-flower1', 'bi-gift',
            'bi-headphones', 'bi-house-door', 'bi-key', 'bi-lightbulb'
        ];

        $gridSize = 0;
        $numPairs = 0;

        switch ($difficulty) {
            case 'medium':
                $numPairs = 10; // 4x5 grid
                break;
            case 'hard':
                $numPairs = 12; // 4x6 grid
                break;
            case 'easy':
            default:
                $numPairs = 8; // 4x4 grid
                break;
        }

        // Seleccionar un subconjunto de iconos al azar
        shuffle($icons);
        $selectedIcons = array_slice($icons, 0, $numPairs);

        // Duplicar los iconos para crear las parejas
        $cards = array_merge($selectedIcons, $selectedIcons);

        // Desordenar el array final de cartas
        shuffle($cards);

        return $cards;
    }
}