<?php

declare(strict_types=1);

/*
 * Задача 2: массивы
 *
 * Нужно заполнить массив 5 на 7 случайными уникальными числами от 1 до 1000..
 * Вывести получившийся массив и суммы по строкам и по столбцам.
 */

/**
 * @return array<array<int>>
 */
function generateArray(): array
{
    $rows = 5;
    $cols = 7;
    $array = [];

    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            $array[$i][$j] = rand(1, 100);
        }
    }

    return $array;
}

/**
 * @param array<array<int>> $array
 * @return void
 */
function printSumRows(array $array): void
{
    $stringNumber = 1;

    foreach ($array as $item) {
        echo "Сумма строки $stringNumber = " . array_sum($item) . PHP_EOL;

        $stringNumber++;
    }
}

/**
 * @param array<array<int>> $array
 * @return void
 */
function printSumCols(array $array): void
{
    $colsCount = count($array[0]);
    $colsIndexArray = range(0, $colsCount - 1);

    foreach ($colsIndexArray as $colIndex) {
        $sum = array_sum(array_column($array, $colIndex));

        echo 'Сумма столбца ' . ($colIndex + 1) . ' = ' . $sum . PHP_EOL;
    }
}

$array = generateArray();

print_r($array);
echo PHP_EOL;
printSumRows($array);
echo PHP_EOL;
printSumCols($array);


