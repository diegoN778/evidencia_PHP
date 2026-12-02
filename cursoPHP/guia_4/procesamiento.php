<?php

declare(strict_types=1);

function bienvenida(string $nombre): void {
    echo "BIENVENIDO " . $nombre . "<br>";
}

function calcularEdad(int $anioNacimiento): int {
    return (int)date("Y") - $anioNacimiento;
}

bienvenida("Diego Novoa");

$edad = calcularEdad(2004);

echo "Edad: " . $edad . " años";

?>
