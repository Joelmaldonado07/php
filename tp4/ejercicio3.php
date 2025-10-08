<?php
function esPalindromo($texto) {
    // Paso 1: Convertir todo a minúsculas
    $texto = strtolower($texto);

    // Paso 2: Quitar los espacios
    $texto = str_replace(' ', '', $texto);

    // Paso 3: Comparar con su versión invertida
    $invertido = strrev($texto);

    // Paso 4: Retornar si es igual
    return $texto === $invertido; // si es igual, devuelve un "es palindromo"
}

// Probar con ejemplos
$ejemplo1 = "Anita lava la tina";
$ejemplo2 = "PHP";

// Mostrar resultados
echo "\"$ejemplo1\" " . (esPalindromo($ejemplo1) ? "es" : "no es") . " un palíndromo.\n";
echo "\"$ejemplo2\" " . (esPalindromo($ejemplo2) ? "es" : "no es") . " un palíndromo.\n";
?>
