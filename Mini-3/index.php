<?php
$price = 40;
$taxRate = 0.08;
function calculateTotal ($price, $taxRate) {
    $orderTotal = ($price * $taxRate) + $price;
    return $orderTotal;
}
echo calculateTotal($price, $taxRate);