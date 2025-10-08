<?php
// Definimos el monto en pesos directamente en el código
$pesos = 200000;

// Función que convierte pesos a dólares
function convertirADolares($pesos) {
    $tasa = 1355; // Tasa fija: 1 dólar = 1355 pesos
    return $pesos / $tasa; // Calcula la conversión
}

// Función que convierte pesos a euros
function convertirAEuros($pesos) {
    $tasa = 1518; // Tasa fija: 1 euro = 1s518 pesos
    return $pesos / $tasa; // Calcula la conversión
}

// Guardamos los resultados de las funciones en variables
$dolares = convertirADolares($pesos);
$euros   = convertirAEuros($pesos);

// Mostramos los resultados, redondeados a 2 decimales
echo "Monto en pesos: " . $pesos . "<br>";
echo "Equivale a: " . round($dolares, 2) . " dólares<br>";
echo "Equivale a: " . round($euros, 2) . " euros<br>";
?>
