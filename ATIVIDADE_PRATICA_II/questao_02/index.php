<?php
$numeros = [];
$pares = [];
$impares = [];

for ($i = 0; $i < 10; $i++) {
    $num = (int) readline("Digite um número: ");
    $numeros[] = $num;
}

foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        $pares[] = $n;
    } else {
        $impares[] = $n;
    }
}

echo "Números pares: " . implode(", ", $pares) . "\n";
echo "Números ímpares: " . implode(", ", $impares) . "\n";
?>