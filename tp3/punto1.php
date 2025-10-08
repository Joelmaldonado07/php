<?php
// Creamos una función que devuelve el número más grande entre tres
function mayorDeTres($a, $b, $c) {
    // Primero asumimos que $a es el mayor
    $mayor = $a;

    // Comparamos $b con el mayor actual
    if ($b > $mayor) {
        $mayor = $b; // si $b es mayor, actualizamos $mayor
    }

    // Comparamos $c con el mayor actual
    if ($c > $mayor) {
        $mayor = $c; // si $c es mayor, actualizamos $mayor
    }

    return $mayor; // devolvemos el mayor número encontrado
}

// Probar la función con distintos valores
echo "Mayor de (5, 8, 2): " . mayorDeTres(5, 8, 2) . "<br>";
echo "Mayor de (10, 7, 15): " . mayorDeTres(10, 7, 15) . "<br>";
echo "Mayor de (3, 3, 3): " . mayorDeTres(3, 3, 3) . "<br>";
?>
