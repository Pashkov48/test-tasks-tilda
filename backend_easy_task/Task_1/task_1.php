<?php

declare(strict_types=1);

/*
 * Задача 1: лесенка
 *
 * Нужно вывести лесенкой числа от 1 до 100.
 * 1
 * 2 3
 * 4 5 6
 * 7 8 9 10
 * ...
 *
 */

/**
 * @return void
 */
function printLadder(): void
{
    $numbers = range(1, 100);
    $rowLength = 1;
    $index = 0;

    while ($index < count($numbers)) {
        $slice = array_slice($numbers, $index, $rowLength);

        $index += $rowLength;
        $rowLength++;

        echo implode(' ', $slice) . PHP_EOL;
    }
}

printLadder();