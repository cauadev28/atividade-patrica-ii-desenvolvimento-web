<?php

$numeros = [];

echo "Digite 10 números:\n";
for ($i = 0; $i < 10; $i++) {
    $numeros[] = (int)trim(fgets(STDIN));
}

$pares = [];
$impares = [];

foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

echo "Números pares:\n";
foreach ($pares as $p) {
    echo $p . " ";
}
echo "\nNúmeros ímpares:\n";
foreach ($impares as $i) {
    echo $i . " ";
}
echo "\n";