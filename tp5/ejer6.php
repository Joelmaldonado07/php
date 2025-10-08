<?php
// Función para calcular IMC y mostrar categoría OMS
function calcularIMC($peso, $altura) {
    if ($altura <= 0) {
        return "Altura inválida.";
    }

    $imc = $peso / ($altura * $altura);
    $imc = round($imc, 2);

    // Categorías según OMS
    if ($imc < 18.5) {
        $categoria = "Bajo peso";
    } elseif ($imc < 25) {
        $categoria = "Normal";
    } elseif ($imc < 30) {
        $categoria = "Sobrepeso";
    } else {
        $categoria = "Obesidad";
    }

    return "IMC: $imc - Categoría: $categoria";
}

// Ejemplo
echo calcularIMC(65, 1.66);  // Peso 70kg, altura 1.75m
?>
