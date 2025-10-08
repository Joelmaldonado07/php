<?php
function generarPassword($longitud) {
    // Letras, números y símbolos
    $caracteres = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=[]{};:,.<>?";
    $password = '';
    $ultimo = '';

    for ($i = 0; $i < $longitud; $i++) {
        do {
            $nuevo = $caracteres[rand(0, strlen($caracteres) - 1)];
        } while ($nuevo === $ultimo); // Evitar caracteres consecutivos iguales

        $password .= $nuevo;
        $ultimo = $nuevo;
    }

    return $password;
}

// Probar con distintas longitudes
echo "Contraseña de 8 caracteres: " . generarPassword(8) . "<br>";
echo "Contraseña de 12 caracteres: " . generarPassword(12) . "<br>";
echo "Contraseña de 16 caracteres: " . generarPassword(16) . "<br>";
?>