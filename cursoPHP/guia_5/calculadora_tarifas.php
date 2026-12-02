<?php

declare(strict_types=1);

function calcularTarifa(string $dia, int $peticiones): float {

    $tarifa = match ($dia) {
        "sabado" => 0.08,
        "domingo" => 0.05,
        default => 0.10
    };

    $total = $peticiones * $tarifa;

    if ($peticiones > 1000) {
        $total = $total * 0.95;
    }

    return $total;
}

$clientes = [
    500, 1200, 800, 1500, 300,
    2000, 750, 1100, 900, 1800
];

$dias = [
    "lunes", "sabado", "domingo", "martes", "viernes",
    "sabado", "miercoles", "domingo", "jueves", "lunes"
];

echo "<h2>FACTURACIÓN DE CLIENTES</h2>";

for ($i = 0; $i < 10; $i++) {

    $total = calcularTarifa($dias[$i], $clientes[$i]);

    echo "<strong>Cliente " . ($i + 1) . "</strong><br>";
    echo "Día: " . $dias[$i] . "<br>";
    echo "Peticiones: " . $clientes[$i] . "<br>";
    echo "Total: $" . number_format($total, 2) . "<br><hr>";
}

?>
