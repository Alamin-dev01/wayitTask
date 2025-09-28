<?php

namespace App\Helpers;

function calculateSaleTotal(array $items): float
{
    $total = 0;
    foreach ($items as $item) {
        $quantity = $item['quantity'] ?? 0;
        $price = $item['price'] ?? 0;
        $discount = $item['discount'] ?? 0;
        $lineTotal = ($price * $quantity) - $discount;
        $total += $lineTotal;
    }
    return round($total, 2);
}
