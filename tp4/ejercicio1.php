<?php
// 1️⃣ Mostrar la fecha actual en formato dd/mm/yyyy

// date("d/m/Y") nos devuelve la fecha actual en el formato que indicamos:
// "d" = día con dos dígitos, "m" = mes con dos dígitos, "Y" = año con cuatro dígitos
$fecha_actual = date("d/m/Y");

// echo imprime en la página web o consola el texto que pongamos
echo "Fecha actual: " . $fecha_actual . "<br>";
// <br> es HTML para un salto de línea

// 2️⃣ Calcular cuántos días faltan para fin de año

// strtotime convierte un texto de fecha en segundos desde el 1/1/1970
$fin_de_ano = strtotime("31 December " . date("Y")); 
// "31 December " . date("Y") construye la fecha del 31/12 del año actual

// time() devuelve los segundos desde el 1/1/1970 hasta ahora
$hoy = time();

// Restamos las fechas en segundos y dividimos entre la cantidad de segundos que tiene un día
$dias_restantes = ceil(($fin_de_ano - $hoy) / (60 * 60 * 24)); 
// ceil() redondea hacia arriba, para que no quede un número decimal

echo "Días restantes para fin de año: " . $dias_restantes . "<br>";

// 3️⃣ Calcular la edad de una persona a partir de su fecha de nacimiento

$fecha_nacimiento = "2007-03-11"; // formato YYYY-MM-DD

// date_create() convierte un string en un objeto fecha que PHP puede manipular
// date_diff() calcula la diferencia entre dos fechas
$edad = date_diff(date_create($fecha_nacimiento), date_create(date("Y-m-d")))->y; 
// ->y nos devuelve solo los años de diferencia

echo "Edad de la persona: " . $edad . " años<br>";
?>

