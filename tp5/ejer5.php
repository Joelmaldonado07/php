<?php
// Lista de dominios permitidos
$dominiosPermitidos = ["gmail.com", "hotmail.com", "yahoo.com"];
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // Validamos el formato del email
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Extraemos el dominio
        $dominio = substr(strrchr($email, "@"), 1);

        // Verificamos si el dominio está permitido
        if (in_array($dominio, $dominiosPermitidos)) {
            $mensaje = "✅ Email válido y dominio permitido.";
        } else {
            $mensaje = "❌ El dominio '$dominio' no está permitido.";
        }
    } else {
        $mensaje = "❌ El email no tiene un formato válido.";
    }
}
?>

<!-- Formulario HTML -->
<form method="post">
    <label>Ingresa tu email:</label>
    <input type="email" name="email" required>
    <button type="submit">Validar</button>
</form>

<p><?php echo $mensaje; ?></p>
