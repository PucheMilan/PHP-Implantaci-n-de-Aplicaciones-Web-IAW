<?php

$carrito = [
    ["producto" => "Portátil", "precio" => 1200, "cantidad" => 1],
    ["producto" => "Ratón", "precio" => 25, "cantidad" => 2],
    ["producto" => "Teclado", "precio" => 45, "cantidad" => 1],
];

function calcularTotal(array $carrito): float {
    $total = 0;
    foreach ($carrito as $item) {
        $total += $item["precio"] * $item["cantidad"];
    }
    return $total;
}

$total = calcularTotal($carrito);

foreach ($carrito as $item) {
    $subtotal = $item["precio"] * $item["cantidad"];
    echo "Producto: {$item['producto']}\n";
    echo "Precio: {$item['precio']} €\n";
    echo "Cantidad: {$item['cantidad']}\n";
    echo "Subtotal: $subtotal €\n\n";
}

$descuento = 0;

if ($total > 1000) {
    $descuento = 0.10;
} elseif ($total > 500) {
    $descuento = 0.05;
}

$importeDescuento = $total * $descuento;
$totalFinal = $total - $importeDescuento;

echo "Total sin descuento: $total €\n";
echo "Descuento aplicado: " . ($descuento * 100) . "%\n";
echo "Total final: $totalFinal €\n";
