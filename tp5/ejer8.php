<?php
session_start();

// Inicializamos array de tareas si no existe
if (!isset($_SESSION['tareas'])) {
    $_SESSION['tareas'] = [];
}

// Agregar tarea enviada por formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['tarea'])) {
    $_SESSION['tareas'][] = ['texto' => $_POST['tarea'], 'completada' => false];
}

// Marcar tarea como completada
if (isset($_GET['completar'])) {
    $index = (int)$_GET['completar'];
    if (isset($_SESSION['tareas'][$index])) {
        $_SESSION['tareas'][$index]['completada'] = true;
    }
}
?>

<!-- Formulario para agregar tarea -->
<form method="post">
    <input type="text" name="tarea" required placeholder="Nueva tarea">
    <button type="submit">Agregar</button>
</form>

<h3>Lista de Tareas:</h3>
<ul>
<?php foreach ($_SESSION['tareas'] as $i => $tarea): ?>
    <li style="text-decoration: <?= $tarea['completada'] ? 'line-through' : 'none' ?>">
        <?= htmlspecialchars($tarea['texto']) ?>
        <?php if (!$tarea['completada']): ?>
            <a href="?completar=<?= $i ?>">Marcar como completada</a>
        <?php else: ?>
            (Completada)
        <?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
