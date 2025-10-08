<?php
function calcularPropina($monto, $porcentaje) {
    $propina = $monto * ($porcentaje / 100);
    $total = $monto + $propina;

    // Formateamos números con 2 decimales y separador de miles
    $propinaFormateada = number_format($propina, 2, '.', ',');
    $totalFormateado = number_format($total, 2, '.', ',');

    return "Propina: $$propinaFormateada<br>Total a pagar: $$totalFormateado";
}

// Ejemplo
echo calcularPropina(120000, 20);  // $120.000 con 20% de propina
?>
