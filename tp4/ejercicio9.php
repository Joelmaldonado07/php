<?php
// 1. Crear un array vacío para guardar los números aleatorios
$numeros = [];

// 2. Llenar el array con 10 números aleatorios entre 1 y 100
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100); // rand(1,100) genera un número aleatorio y lo agregamos al array
}

// 3. Mostrar el array antes de ordenar
echo "<h3>Antes de ordenar:</h3>";
echo implode(", ", $numeros); 
// implode convierte el array en un string separado por comas para mostrarlo en pantalla

// 4. Ordenamiento manual usando el método burbuja
$long = count($numeros); // count() devuelve la cantidad de elementos del array
for ($i = 0; $i < $long - 1; $i++) { // primer bucle para recorrer el array varias veces
    for ($j = 0; $j < $long - $i - 1; $j++) { // segundo bucle para comparar elementos adyacentes
        if ($numeros[$j] > $numeros[$j + 1]) { // si el actual es mayor que el siguiente
            // 5. Intercambiar los valores
            $temp = $numeros[$j];          // guardamos temporalmente el valor actual
            $numeros[$j] = $numeros[$j + 1]; // ponemos el siguiente en la posición actual
            $numeros[$j + 1] = $temp;       // ponemos el valor guardado en la posición siguiente
        }
    }
}

// 6. Mostrar el array después de ordenar
echo "<h3>Después de ordenar:</h3>";
echo implode(", ", $numeros); // ahora el array está ordenado de menor a mayor
?>
