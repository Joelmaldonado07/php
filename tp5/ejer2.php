<?php

// Array con temperaturas promedio de cada mes
$temperaturas = [28, 29, 31, 35, 33, 30, 29, 27, 26, 25, 24, 22];
$meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
          "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];

// Calculamos la temperatura máxima y mínima
$maxTemp = max($temperaturas);
$minTemp = min($temperaturas);

// Obtenemos el índice de esas temperaturas
$mesMax = array_search($maxTemp, $temperaturas);
$mesMin = array_search($minTemp, $temperaturas);

// Calculamos el promedio
$promedio = array_sum($temperaturas) / count($temperaturas);

// Mostramos resultados
echo "Temperatura máxima: $maxTemp ºC en " . $meses[$mesMax] . "<br>";
echo "Temperatura mínima: $minTemp ºC en " . $meses[$mesMin] . "<br>";
echo "Promedio anual: " . round($promedio, 2) . " ºC<br>";

?>
