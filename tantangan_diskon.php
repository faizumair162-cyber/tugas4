<?php
$belanja =
[
    "baju" => 50000,
    "celana" => 75000,
    "sepatu" => 150000,
    "topi" => 25000
];

$total = 0;
foreach ($belanja as $barang => $harga) 
    echo "$barang : "Rp" . number_format($harga, 0, ',', '.') . "<br>";
    $total += $harga;

 echo "<hr>";
 echo "Total Belanja : "Rp" . number_format($harga, 0, ',', '.') . "<br>";
 
 if ($total > 200000) 
    $diskon = $total * 0.10;
    $total -= $diskon;
    echo "Diskon 10% : "Rp" . number_format($diskon, 0, ',', '.') . "<br>";
 }