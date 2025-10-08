<?php

// Número decimal que vamos a convertir
$decimal = 255;

// Convertimos a otros sistemas numéricos
$binario = decbin($decimal);     // A binario
$octal = decoct($decimal);       // A octal
$hex = dechex($decimal);         // A hexadecimal

// Mostramos resultados
echo "Número decimal: $decimal<br>";
echo "Binario: $binario<br>";
echo "Octal: $octal<br>";
echo "Hexadecimal: $hex<br>";

?>
