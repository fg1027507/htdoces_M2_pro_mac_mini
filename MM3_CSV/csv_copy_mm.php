<?php
$wFile = require __DIR__ . "MM3_CSV/inventory_copy.csv";
$inventory = require __DIR__ . "MM3_CSV/inventory.csv";
$inventory = array($inventory)
$file = fopen("inventory_copy.csv", "W");
foreach ($inventory as $data) {
    fputcsv($file, $data);
}
?>