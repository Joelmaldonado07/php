<?php
if (isset($_POST['frase'])) {
    $frase = strtolower($_POST['frase']); // Pasar a minúsculas
    $vocales = ['a', 'e', 'i', 'o', 'u'];
    $cantVocales = 0;
    $cantConsonantes = 0;

    // Recorrer cada carácter
    for ($i = 0; $i < strlen($frase); $i++) {
        $letra = $frase[$i];
        if (ctype_alpha($letra)) { // Solo letras
            if (in_array($letra, $vocales)) {
                $cantVocales++;
            } else {
                $cantConsonantes++;
            }
        }
    }

    $total = $cantVocales + $cantConsonantes;
    $porcentajeVocales = $total > 0 ? ($cantVocales / $total * 100) : 0;
    $porcentajeConsonantes = $total > 0 ? ($cantConsonantes / $total * 100) : 0;

    echo "<h3>Resultados:</h3>";
    echo "Frase: \"$frase\"<br>";
    echo "Vocales: $cantVocales (" . number_format($porcentajeVocales, 2) . "%)<br>";
    echo "Consonantes: $cantConsonantes (" . number_format($porcentajeConsonantes, 2) . "%)<br>";
} else {
    ?>
    <form method="post">
        <label>Ingresa una frase:</label><br>
        <input type="text" name="frase" required size="50">
        <button type="submit">Analizar</button>
    </form>
    <?php
}
?>