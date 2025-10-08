<?php
// Crear array con 10 números aleatorios entre 1 y 100
$numeros = [];
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

// Mostrar antes
echo "<h3>Antes de ordenar:</h3>";
echo implode(" - ", $numeros) . "<br>";

// Ordenamiento manual (Burbuja)
$n = count($numeros);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($numeros[$j] > $numeros[$j + 1]) {
            // Intercambio
            $temp = $numeros[$j];
            $numeros[$j] = $numeros[$j + 1];
            $numeros[$j + 1] = $temp;
        }
    }
}

// Mostrar después
echo "<h3>Después de ordenar:</h3>";
echo implode(" - ", $numeros);
?>