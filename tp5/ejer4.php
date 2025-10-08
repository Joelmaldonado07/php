<?php

// Número ingresado por el usuario (1 al 12)
$numero = 4;

if ($numero >= 1 && $numero <= 12) {
    echo "<h3>Tabla del $numero</h3>";
    echo "<table border='1' cellpadding='5'>";
    for ($i = 1; $i <= 12; $i++) {
        $resultado = $numero * $i;
        echo "<tr><td>$numero x $i</td><td>$resultado</td></tr>";
    }
    echo "</table>";
} else {
    echo "Por favor ingresa un número entre 1 y 12.";
}

?>
