<?php

declare(strict_types=1);

echo 'ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!', PHP_EOL;

$byeCount = 0;

while (true) {
    $input = fgets(STDIN);

    if ($input === false) {
        break;
    }

    $input = trim($input);

    if (preg_match('/^пока!$/iu', $input) === 1) {
        $byeCount++;

        if ($byeCount >= 3) {
            echo 'ДО СВИДАНИЯ, МИЛЫЙ!', PHP_EOL;
            break;
        }
    } else {
        $byeCount = 0;
    }

    if (substr($input, -1) === '!') {
        echo 'НЕТ, НИ РАЗУ С ' . random_int(1930, 1950) . ' ГОДА!', PHP_EOL;
    } else {
        echo 'АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!', PHP_EOL;
    }
}
