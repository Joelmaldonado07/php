<?php
function esPalindromo($texto) {
    // Pasar a minúsculas y quitar espacios
    $procesado = strtolower(str_replace(" ", "", $texto));

    // Invertir el texto
    $invertido = strrev($procesado);

    // Comparar original procesado con el invertido
    return $procesado === $invertido;
}

// Probar la función
$frases = ["Anita lava la tina", "PHP"];

foreach ($frases as $frase) {
    if (esPalindromo($frase)) {
        echo "\"$frase\" es un palíndromo.<br>";
    } else {
        echo "\"$frase\" no es un palíndromo.<br>";
    }
}
?>