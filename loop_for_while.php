<?php
//Looping dengan for
for ($i = 1; $i <= 10; $i++) {
    echo "Perulangan ke-$i<br>";
} 
echo "<br>";

//Looping dengan while
$j = 1; 
while ($j <= 10) {
    echo "Perulangan ke-$j<br>";
    $j++;
}

echo "<br>";
//Looping dengan while 
$j = 1; 
while ($j <= 3) {
    echo "Ini while ke-$j<br>";
    $j++;
}

echo "<hr>";

//froeach array
$buah = array("Pisang", "Apel", "Mangga", "Jeruk");
foreach ($buah as $item) {
    echo "saya suka $item <br>";
}
