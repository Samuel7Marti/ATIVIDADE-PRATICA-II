<?php
function celsiusToFahrenheit($c) {
    return ($c * 9/5) + 32;
}

function fahrenheitToCelsius($f) {
    return ($f - 32) * 5/9;
}

$temp = (float) readline("Digite a temperatura: ");
$escala = strtoupper(readline("Converter para (C/F)? "));

if ($escala == "F") {
    echo "$temp °C = " . celsiusToFahrenheit($temp) . " °F\n";
} elseif ($escala == "C") {
    echo "$temp °F = " . fahrenheitToCelsius($temp) . " °C\n";
} else {
    echo "Escala inválida!\n";
}
?>