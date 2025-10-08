<?php
// Fecha actual
$fecha_actual = date("d/m/Y");
echo "La fecha actual es: " . $fecha_actual;
?>

<?php
// Fecha actual
$hoy = new DateTime();

// Último día del año
$fin_anio = new DateTime(date("Y") . "-12-31");

// Diferencia en días
$diferencia = $hoy->diff($fin_anio);

echo "Faltan " . $diferencia->days . " días para fin de año.";
?>

<?php
// Ejemplo: fecha de nacimiento
$fecha_nacimiento = new DateTime("2000-05-15");

// Fecha actual
$hoy = new DateTime();

// Calcular diferencia
$edad = $hoy->diff($fecha_nacimiento);

echo "La persona tiene " . $edad->y . " años.";
?>
