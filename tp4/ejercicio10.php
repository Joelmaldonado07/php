<?php

function contarVocalesYConsonantes($frase) {
    // Convertimos a minúsculas para simplificar comparaciones
    $frase = mb_strtolower($frase, 'UTF-8');

    $vocales = 0;
    $consonantes = 0;

    // Recorremos carácter por carácter
    for ($i = 0; $i < mb_strlen($frase); $i++) {
        $char = mb_substr($frase, $i, 1);

        // Verificamos si es una letra (a-z)
        if (preg_match('/[a-záéíóúüñ]/u', $char)) {
            if (preg_match('/[aeiouáéíóúü]/u', $char)) {
                $vocales++;
            } else {
                $consonantes++;
            }
        }
    }

    $total = $vocales + $consonantes;

    if ($total == 0) {
        echo "No se encontraron letras.\n";
        return;
    }

    // Calculamos porcentajes
    $porcentajeVocales = ($vocales / $total) * 100;
    $porcentajeConsonantes = ($consonantes / $total) * 100;

    // Mostramos resultados
    echo "Frase: \"$frase\"\n";
    echo "Vocales: $vocales (" . round($porcentajeVocales, 2) . "%)\n";
    echo "Consonantes: $consonantes (" . round($porcentajeConsonantes, 2) . "%)\n";
}

// Ejemplo de uso
$frase = "Hola, ¿cómo estás hoy?";
contarVocalesYConsonantes($frase);

?>
