<?php
$frase="Hoy es un buen dia";

$cantidadPalabras=str_word_count($frase); // cuenta las palabras

$textoSinEspacios = str_replace(' ', '', $frase);//quita los espacios
$cantidadLetras = strlen($textoSinEspacios);

// Palabra más larga
$palabras = explode(" ", $frase);
$palabra_mas_larga = "";
$longitud_max = 0;

foreach ($palabras as $p) {
    if (strlen($p) > $longitud_max) {
        $longitud_max = strlen($p);
        $palabraMasLarga = $p;
    }
}


echo "La cantidad de letras en el texto es: " . $cantidadLetras;
echo "La cantidad de palabras en el texto es: " . $cantidadPalabras;
echo "La palabra más larga es: " . $palabraMasLarga;

?>

