<?php

function cParaF($c) {
    return $c * 9 / 5 + 32;
}

function fParaC($f) {
    return ($f - 32) * 5 / 9;
}

echo "Digite a temperatura: ";
$temp = (float)trim(fgets(STDIN));

echo "Digite a escala (C ou F): ";
$escala = strtoupper(trim(fgets(STDIN)));

if ($escala == "C") {
    $f = cParaF($temp);
    echo "$temp °C = " . number_format($f, 2) . " °F\n";
} elseif ($escala == "F") {
    $c = fParaC($temp);
    echo "$temp °F = " . number_format($c, 2) . " °C\n";
} else {
    echo "Escala inválida\n";
}