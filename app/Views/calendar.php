<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de Eventos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .calendar-day { min-height: 120px; position: relative; }
        .calendar-day .day-number { font-size: 1.2rem; font-weight: bold; }
        .calendar-day .btn-add-event { position: absolute; top: 5px; right: 5px; display: none; }
        .calendar-day:hover .btn-add-event { display: block; }
        .event { font-size: 0.8rem; padding: 2px 5px; margin-bottom: 3px; border-radius: 3px; background-color: #e9ecef; }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/menu.php'; ?>

    <div class="container mt-5">
        <?php
            // Lógica para la navegación y el título del calendario
            $timestamp = mktime(0, 0, 0, $month, 1, $year);
            // Usamos IntlDateFormatter para obtener el nombre del mes (reemplaza al obsoleto strftime)
            $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::LONG, IntlDateFormatter::NONE, null, null, 'LLLL');
            $monthName = $formatter->format($timestamp);
            $prevMonth = $month == 1 ? 12 : $month - 1;
            $prevYear = $month == 1 ? $year - 1 : $year;
            $nextMonth = $month == 12 ? 1 : $month + 1;
            $nextYear = $month == 12 ? $year + 1 : $year;
        ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php?action=calendar&month=<?= $prevMonth ?>&year=<?= $prevYear ?>" class="btn btn-outline-primary">&laquo; Anterior</a>
            <h1 class="text-capitalize"><?= $monthName . ' ' . $year ?></h1>
            <a href="index.php?action=calendar&month=<?= $nextMonth ?>&year=<?= $nextYear ?>" class="btn btn-outline-primary">Siguiente &raquo;</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Lunes</th>
                    <th>Martes</th>
                    <th>Miércoles</th>
                    <th>Jueves</th>
                    <th>Viernes</th>
                    <th>Sábado</th>
                    <th>Domingo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                    $firstDayOfWeek = date('N', $timestamp); // 1 (para Lunes) hasta 7 (para Domingo)
                    $dayCounter = 1;
                    echo '<tr>';

                    // Celdas vacías al principio del mes
                    for ($i = 1; $i < $firstDayOfWeek; $i++) {
                        echo '<td class="bg-light"></td>';
                    }

                    // Días del mes
                    while ($dayCounter <= $daysInMonth) {
                        if (date('N', mktime(0, 0, 0, $month, $dayCounter, $year)) == 1 && $dayCounter > 1) {
                            echo '</tr><tr>';
                        }

                        $currentDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($dayCounter, 2, '0', STR_PAD_LEFT);
                        $isToday = ($currentDate == date('Y-m-d')) ? 'bg-info bg-opacity-10' : '';

                        echo "<td class='calendar-day $isToday'>";
                        echo "<div class='day-number'>$dayCounter</div>";
                        echo "<a href='index.php?action=eventForm&date=$currentDate' class='btn btn-sm btn-success btn-add-event'>+</a>";

                        // Mostrar eventos
                        if (isset($events[$dayCounter])) {
                            foreach ($events[$dayCounter] as $event) {
                                echo "<div class='event'><a href='index.php?action=eventForm&id={$event['id']}' class='text-decoration-none text-dark'>" . htmlspecialchars($event['title']) . "</a></div>";
                            }
                        }

                        echo '</td>';
                        $dayCounter++;
                    }

                    // Celdas vacías al final del mes
                    $lastDayOfWeek = date('N', mktime(0, 0, 0, $month, $daysInMonth, $year));
                    for ($i = $lastDayOfWeek; $i < 7; $i++) {
                        echo '<td class="bg-light"></td>';
                    }

                    echo '</tr>';
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>