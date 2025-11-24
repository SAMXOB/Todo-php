<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juego de Memoria</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .game-board {
            display: grid;
            gap: 10px;
            grid-template-columns: repeat(4, 1fr);
        }
        .game-board.medium { grid-template-columns: repeat(5, 1fr); }
        .game-board.hard { grid-template-columns: repeat(6, 1fr); }

        .card-container {
            aspect-ratio: 1 / 1;
            perspective: 1000px;
            cursor: pointer;
        }
        .card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }
        .card-container.flipped .card-inner {
            transform: rotateY(180deg);
        }
        .card-face {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem;
            border-radius: 5px;
        }
        .card-front { background-color: #6c757d; color: white; }
        .card-back { background-color: #f8f9fa; color: #212529; transform: rotateY(180deg); }
        .card-container.matched { cursor: default; opacity: 0.5; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Juego de Memoria</h1>

        <!-- Controles -->
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <form method="GET" action="index.php" class="d-flex align-items-center">
                    <input type="hidden" name="action" value="memoryGame">
                    <label for="difficulty" class="form-label me-2 mb-0">Dificultad:</label>
                    <select name="difficulty" id="difficulty" class="form-select w-auto me-2" onchange="this.form.submit()">
                        <option value="easy" <?= $difficulty == 'easy' ? 'selected' : '' ?>>Fácil (4x4)</option>
                        <option value="medium" <?= $difficulty == 'medium' ? 'selected' : '' ?>>Medio (4x5)</option>
                        <option value="hard" <?= $difficulty == 'hard' ? 'selected' : '' ?>>Difícil (4x6)</option>
                    </select>
                </form>
                <div>
                    <strong>Movimientos: <span id="moves">0</span></strong> | 
                    <strong>Pares: <span id="pairs-found">0</span> / <?= count($cards) / 2 ?></strong>
                </div>
            </div>
        </div>

        <!-- Tablero de Juego -->
        <div id="game-board" class="game-board <?= htmlspecialchars($difficulty) ?>">
            <?php foreach ($cards as $cardIcon): ?>
                <div class="card-container" data-icon="<?= $cardIcon ?>">
                    <div class="card-inner">
                        <div class="card-face card-front"><i class="bi bi-question-lg"></i></div>
                        <div class="card-face card-back"><i class="bi <?= $cardIcon ?>"></i></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const board = document.getElementById('game-board');
            const movesSpan = document.getElementById('moves');
            const pairsFoundSpan = document.getElementById('pairs-found');
            const totalPairs = <?= count($cards) / 2 ?>;

            let flippedCards = [];
            let moves = 0;
            let pairsFound = 0;
            let canFlip = true;

            board.addEventListener('click', (e) => {
                const cardContainer = e.target.closest('.card-container');

                if (!cardContainer || !canFlip || cardContainer.classList.contains('flipped') || cardContainer.classList.contains('matched')) {
                    return;
                }

                cardContainer.classList.add('flipped');
                flippedCards.push(cardContainer);

                if (flippedCards.length === 2) {
                    canFlip = false;
                    moves++;
                    movesSpan.textContent = moves;
                    checkForMatch();
                }
            });

            function checkForMatch() {
                const [card1, card2] = flippedCards;
                const isMatch = card1.dataset.icon === card2.dataset.icon;

                if (isMatch) {
                    pairsFound++;
                    pairsFoundSpan.textContent = pairsFound;
                    card1.classList.add('matched');
                    card2.classList.add('matched');
                    resetFlippedCards();
                    checkWin();
                } else {
                    setTimeout(() => {
                        card1.classList.remove('flipped');
                        card2.classList.remove('flipped');
                        resetFlippedCards();
                    }, 1000);
                }
            }

            function resetFlippedCards() {
                flippedCards = [];
                canFlip = true;
            }

            function checkWin() {
                if (pairsFound === totalPairs) {
                    setTimeout(() => {
                        alert(`¡Felicidades! Has ganado en ${moves} movimientos.`);
                    }, 500);
                }
            }
        });
    </script>
</body>
</html>