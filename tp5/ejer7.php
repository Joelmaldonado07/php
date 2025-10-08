<?php
// Texto de ejemplo
$texto = "Hola soy cande!";

// Codificar a Base64
$codificado = base64_encode($texto);

// Decodificar de Base64
$decodificado = base64_decode($codificado);

echo "Texto original: $texto<br>";
echo "Codificado en Base64: $codificado<br>";
echo "Decodificado: $decodificado<br>";
?>
