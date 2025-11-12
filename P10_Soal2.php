<?php
$jam = $_GET['jam'];
$gajiPokok = 2000;
$gajiLembur = 3000;

if ($jam < 25){
    $gajiSum = $jam * $gajiPokok;
    echo "Gaji = ".$gajiSum; 
}
else {
    $gajiSum = ((24 * $gajiPokok) + (($jam - 24) * $gajiLembur) );
    echo "Gaji = ".$gajiSum;
}
?>
