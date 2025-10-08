<?php
// Generar matriz 4x4 con números aleatorios entre 1 y 50
$matriz = [];
$sumaTotal = 0;

for ($i = 0; $i < 4; $i++) {
    $fila = [];
    for ($j = 0; $j < 4; $j++) {
        $num = rand(1, 50);
        $fila[] = $num;
        $sumaTotal += $num;
    }
    $matriz[] = $fila;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Matriz 4x4</title>
    <style>
        table { border-collapse: collapse; margin: 12px 0; }
        td, th { border: 1px solid #333; padding: 8px 12px; text-align: center; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Matriz 4x4 (1-50)</h2>
    <table>
        <tr>
            <th colspan="4">Valores</th>
        </tr>
        <?php foreach ($matriz as $fila): ?>
            <tr>
                <?php foreach ($fila as $valor): ?>
                    <td><?php echo $valor; ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
    <p><strong>Suma de todos los elementos:</strong> <?php echo $sumaTotal; ?></p>
</body>
</html>