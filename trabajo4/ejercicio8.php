<?php
session_start();

// Si no existe un número guardado en la sesión, generamos uno nuevo
if (!isset($_SESSION['numero'])) {
    $_SESSION['numero'] = rand(1, 50);
}

// Procesar intento del usuario
if (isset($_POST['intento'])) {
    $intento = (int) $_POST['intento'];
    $numero = $_SESSION['numero'];

    if ($intento == $numero) {
        echo "¡Correcto! El número era $numero.<br>";
        echo '<a href="?reiniciar=1">Jugar de nuevo</a>';
    } elseif ($intento > $numero) {
        echo "El número es menor que $intento. Intenta de nuevo.<br>";
    } else {
        echo "El número es mayor que $intento. Intenta de nuevo.<br>";
    }
}

// Opción para reiniciar el juego
if (isset($_GET['reiniciar'])) {
    unset($_SESSION['numero']);
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?')); // Recarga sin parámetros
    exit;
}
?>

<form method="post">
    <label>Ingresa un número (1-50):</label><br>
    <input type="number" name="intento" min="1" max="50" required>
    <button type="submit">Adivinar</button>
</form>