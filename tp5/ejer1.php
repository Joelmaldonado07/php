<?php

// Función que verifica si un número es primo
function esPrimo($numero) {
    if ($numero <= 1) return false; // 0 y 1 no son primos
    for ($i = 2; $i <= sqrt($numero); $i++) { //calcula la raíz cuadrada de un número
        if ($numero % $i == 0) return false; // Si es divisible, no es primo
    }
    return true;
}

// Definimos el rango (puedes reemplazarlos por datos del usuario)
$inicio = 0;
$fin = 100;

// Contador de primos encontrados
$contadorPrimos = 0;

echo "Números primos entre $inicio y $fin:<br>";

// Recorremos el rango
for ($i = $inicio; $i <= $fin; $i++) {
    if (esPrimo($i)) {
        echo "$i ";
        $contadorPrimos++;
    }
}

echo "<br>Total de números primos encontrados: $contadorPrimos";

?>
