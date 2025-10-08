<?php
// Lanzamos dos dados (números entre 1 y 6)
$dado1 = rand(1, 6); //La función rand() genera un número entero aleatorio dentro de un rango
$dado2 = rand(1, 6);

$suma = $dado1 + $dado2;

echo "Dado 1: $dado1<br>";
echo "Dado 2: $dado2<br>";
echo "Suma: $suma<br>";

if ($dado1 == $dado2) {
    echo "<strong>Doble!</strong>";
}
?>