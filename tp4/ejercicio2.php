<?php
// Array con 10 nombres
$nombres = ["Candela", "Mirko", "Julieta", "Lucía", "Abril", "Malena", "Joaquín", "Tomás"];

// Nombre a buscar (definido en el código)
$nombreBuscado = "candela";

// Convertimos todo el array a minúsculas para comparación sin importar mayúsculas
$nombresLower = array_map('strtolower', $nombres);

// Buscamos el nombre en el array
$posicion = array_search(strtolower($nombreBuscado), $nombresLower);

// Mostramos el resultado
if ($posicion !== false) {
    echo "Nombre encontrado: {$nombres[$posicion]} en la posición $posicion.";
} else {
    echo "Nombre no encontrado.";
}
?>
