<?php

$frutas = [];

echo "Digite 5 frutas:\n";
for ($i = 0; $i < 5; $i++) {
    $frutas[] = trim(fgets(STDIN));
}

sort($frutas);

echo "Frutas em ordem alfabética:\n";
foreach ($frutas as $fruta) {
    echo $fruta . "\n";
}