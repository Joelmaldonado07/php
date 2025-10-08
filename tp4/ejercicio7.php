<?php
// Función para generar contraseñas
function generarPassword($longitud) {
    // Conjunto de caracteres permitidos: letras mayúsculas, minúsculas, números y símbolos
    $caracteres = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-+=<>?";

    $password = ""; // Variable donde iremos armando la contraseña
    $ultimoCaracter = ""; // Para controlar que no se repita el anterior

    for ($i = 0; $i < $longitud; $i++) {
        // Tomamos un carácter aleatorio de la lista
        $nuevoCaracter = $caracteres[rand(0, strlen($caracteres) - 1)];

        // Verificamos que no sea igual al último agregado
        while ($nuevoCaracter === $ultimoCaracter) {
            $nuevoCaracter = $caracteres[rand(0, strlen($caracteres) - 1)];
        }

        // Lo agregamos a la contraseña
        $password .= $nuevoCaracter;

        // Actualizamos el último carácter para la siguiente iteración
        $ultimoCaracter = $nuevoCaracter;
    }

    return $password; // Devolvemos la contraseña generada
}

// Generamos contraseñas de distintas longitudes
echo "Password de 8 caracteres: " . generarPassword(8) . "<br>";
echo "Password de 12 caracteres: " . generarPassword(12) . "<br>";
echo "Password de 16 caracteres: " . generarPassword(16) . "<br>";
?>
