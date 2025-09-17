<?php
$frutas = [];

for ($i = 0; $i < 5; $i++) {
    $frutas[] = readline("Digite uma fruta: ");
}

sort($frutas);

echo "Frutas em ordem alfabética:\n";
foreach ($frutas as $f) {
    echo "- $f\n";
}
?>