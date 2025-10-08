<?php
// Array con 10 nombres
$nombres = ['Ana', 'Luis', 'María', 'Pedro', 'Carla', 'Sofía', 'Juan', 'Marta', 'Diego', 'Lucía'];

// Si el usuario envía el formulario
if (isset($_POST['nombre'])) {
    $buscado = strtolower(trim($_POST['nombre'])); // Normalizamos a minúsculas
    $encontrado = false;
    $posicion = -1;

    // Recorremos el array para buscar
    foreach ($nombres as $index => $nombre) {
        if (strtolower($nombre) === $buscado) {
            $encontrado = true;
            $posicion = $index;
            break;
        }
    }

    // Mostrar resultado
    if ($encontrado) {
        echo "El nombre <strong>$buscado</strong> se encontró en la posición <strong>$posicion</strong> del array.";
    } else {
        echo "El nombre <strong>$buscado</strong> no se encontró en la lista.";
    }
} else {
    // Formulario para ingresar el nombre
    ?>
    <form method="post">
        <label>Ingresa un nombre a buscar:</label>
        <input type="text" name="nombre" required>
        <button type="submit">Buscar</button>
    </form>
    <?php
}
?>