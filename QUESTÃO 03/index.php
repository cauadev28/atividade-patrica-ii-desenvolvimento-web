<?php

$produtos = [
    ['nome' => 'Produto1', 'quantidade' => 2, 'preco' => 10],
    ['nome' => 'Produto2', 'quantidade' => 5, 'preco' => 7],
    ['nome' => 'Produto3', 'quantidade' => 1, 'preco' => 20],
    ['nome' => 'Produto4', 'quantidade' => 3, 'preco' => 15],
];

echo "Nome       Quantidade  Preço Unit.  Valor Total\n";
echo "----------------------------------------------\n";

foreach ($produtos as $p) {
    $total = $p['quantidade'] * $p['preco'];
    echo str_pad($p['nome'], 11);
    echo str_pad($p['quantidade'], 12);
    echo str_pad($p['preco'], 13);
    echo $total . "\n";
}