<?php
// Creamos un array multidimensional con info de 5 alumnos
$alumnos = [
    ["nombre" => "Ana", "edad" => 18, "nota" => 8],
    ["nombre" => "Pedro", "edad" => 19, "nota" => 7],
    ["nombre" => "Juan", "edad" => 18, "nota" => 9],
    ["nombre" => "María", "edad" => 20, "nota" => 6],
    ["nombre" => "Lucía", "edad" => 19, "nota" => 10]
];

// Creamos la tabla HTML
echo "<table border='1'>"; // border='1' dibuja bordes en la tabla
echo "<tr><th>Nombre</th><th>Edad</th><th>Nota</th></tr>"; // encabezado de la tabla

$totalNotas = 0; // variable para sumar todas las notas

// Recorremos el array de alumnos con foreach
foreach ($alumnos as $alumno) {
    echo "<tr>"; // nueva fila por cada alumno
    echo "<td>" . $alumno["nombre"] . "</td>"; // celda con nombre
    echo "<td>" . $alumno["edad"] . "</td>";   // celda con edad
    echo "<td>" . $alumno["nota"] . "</td>";   // celda con nota
    echo "</tr>";

    $totalNotas += $alumno["nota"]; // sumamos la nota para luego calcular promedio
}

echo "</table>";

// Calculamos el promedio
$promedio = $totalNotas / count($alumnos); // count() devuelve la cantidad de elementos del array
echo "Promedio de notas: " . $promedio;
?>

