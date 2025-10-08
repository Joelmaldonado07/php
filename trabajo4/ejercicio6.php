<?php
// Funciones de conversión con tasas fijas
function pesosADolares($pesos) {
    $tasa = 1000; // 1 USD = 1000 ARS (ejemplo)
    return $pesos / $tasa;
}

function pesosAEuros($pesos) {
    $tasa = 1100; // 1 EUR = 1100 ARS (ejemplo)
    return $pesos / $tasa;
}

// Procesar formulario
if (isset($_POST['pesos'])) {
    $pesos = (float) $_POST['pesos'];
    $dolares = pesosADolares($pesos);
    $euros = pesosAEuros($pesos);

    echo "<h3>Conversión de $pesos pesos:</h3>";
    echo "Dólares: " . number_format($dolares, 2) . " USD<br>";
    echo "Euros: " . number_format($euros, 2) . " EUR<br><br>";
}
?>

<form method="post">
    <label>Ingresa un monto en pesos:</label><br>
    <input type="number" name="pesos" step="0.01" required>
    <br><br>
    <button type="submit">Convertir</button>
</form>