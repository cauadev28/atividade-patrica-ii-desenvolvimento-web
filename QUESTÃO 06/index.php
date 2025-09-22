<?php

function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * $raio * $raio;
}

echo "Escolha a figura (quadrado, retangulo, circulo): ";
$figura = strtolower(trim(fgets(STDIN)));

if ($figura == "quadrado") {
    echo "Digite o lado: ";
    $lado = (float)trim(fgets(STDIN));
    $area = areaQuadrado($lado);
    echo "Área: " . number_format($area, 2) . "\n";
} elseif ($figura == "retangulo") {
    echo "Digite a base: ";
    $base = (float)trim(fgets(STDIN));
    echo "Digite a altura: ";
    $altura = (float)trim(fgets(STDIN));
    $area = areaRetangulo($base, $altura);
    echo "Área: " . number_format($area, 2) . "\n";
} elseif ($figura == "circulo") {
    echo "Digite o raio: ";
    $raio = (float)trim(fgets(STDIN));
    $area = areaCirculo($raio);
    echo "Área: " . number_format($area, 2) . "\n";
} else {
    echo "Figura inválida\n";
}