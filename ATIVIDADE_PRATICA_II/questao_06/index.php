<?php
function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * pow($raio, 2);
}

$figura = strtolower(readline("Qual figura? (quadrado/retangulo/circulo): "));

switch ($figura) {
    case "quadrado":
        $lado = (float) readline("Digite o lado: ");
        echo "Área do quadrado: " . areaQuadrado($lado) . "\n";
        break;

    case "retangulo":
        $base = (float) readline("Digite a base: ");
        $altura = (float) readline("Digite a altura: ");
        echo "Área do retângulo: " . areaRetangulo($base, $altura) . "\n";
        break;

    case "circulo":
        $raio = (float) readline("Digite o raio: ");
        echo "Área do círculo: " . areaCirculo($raio) . "\n";
        break;

    default:
        echo "Figura inválida!\n";
}
?>