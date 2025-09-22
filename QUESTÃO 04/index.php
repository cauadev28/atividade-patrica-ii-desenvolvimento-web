<?php

$matriz1 = [];
$matriz2 = [];

echo "Digite os números da matriz 1 (3x3):\n";
for ($i=0; $i<3; $i++) {
    for ($j=0; $j<3; $j++) {
        echo "Elemento [$i][$j]: ";
        $matriz1[$i][$j] = (int)trim(fgets(STDIN));
    }
}

echo "Digite os números da matriz 2 (3x3):\n";
for ($i=0; $i<3; $i++) {
    for ($j=0; $j<3; $j++) {
        echo "Elemento [$i][$j]: ";
        $matriz2[$i][$j] = (int)trim(fgets(STDIN));
    }
}

echo "Matriz resultante da soma:\n";
for ($i=0; $i<3; $i++) {
    for ($j=0; $j<3; $j++) {
        $soma = $matriz1[$i][$j] + $matriz2[$i][$j];
        echo $soma . " ";
    }
    echo "\n";
}