<?php
session_start();

// Si aún no hay número generado, lo generamos y lo guardamos en la sesión
if (!isset($_SESSION['numero_secreto'])) {
    $_SESSION['numero_secreto'] = rand(1, 50);
}

// Inicializamos mensaje vacío
$mensaje = "";

// Revisamos si el usuario envió un intento
if (isset($_POST['adivinar'])) {
    $intento = (int)$_POST['numero'];

    if ($intento < $_SESSION['numero_secreto']) {
        $mensaje = "El número es mayor que $intento.";
    } elseif ($intento > $_SESSION['numero_secreto']) {
        $mensaje = "El número es menor que $intento.";
    } else {
        $mensaje = "¡Felicidades! ¡Adivinaste el número: " . $_SESSION['numero_secreto'] . "!";
        // Reiniciamos el juego generando otro número
        unset($_SESSION['numero_secreto']);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Juego de Adivinanza</title>
</head>
<body>
    <h1>Juego de Adivinanza</h1>
    <p>Adivina un número entre 1 y 50</p>

    <form method="post">
        <input type="number" name="numero" min="1" max="50" required>
        <button type="submit" name="adivinar">Adivinar</button>
    </form>

    <p><?php echo $mensaje; ?></p>
</body>
</html>

