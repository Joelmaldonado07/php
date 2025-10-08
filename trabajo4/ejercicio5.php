<?php
if (isset($_POST['frase'])) {
    $frase = trim($_POST['frase']);

    // Cantidad de palabras
    $cantidadPalabras = str_word_count($frase);

    // Cantidad de letras (quitando espacios)
    $soloLetras = str_replace(" ", "", $frase);
    $cantidadLetras = strlen($soloLetras);

    // Palabra más larga
    $palabras = explode(" ", $frase);
    $palabraLarga = "";
    foreach ($palabras as $palabra) {
        if (strlen($palabra) > strlen($palabraLarga)) {
            $palabraLarga = $palabra;
        }
    }

    echo "<h3>Resultados:</h3>";
    echo "Frase: $frase<br>";
    echo "Cantidad de palabras: $cantidadPalabras<br>";
    echo "Cantidad de letras: $cantidadLetras<br>";
    echo "Palabra más larga: $palabraLarga";
} else {
    ?>
    <form method="post">
        <label>Ingresa una frase:</label><br>
        <input type="text" name="frase" required size="50">
        <br>
        <button type="submit">Analizar</button>
    </form>
    <?php
}
?>