<html>
<head>
    <title>Hasil Upah Golongan</title>
</head>
<body>
<h1>Hasil Perhitungan Upah Golongan</h1>

<?php
$jam = $_POST['jam'];
$golongan = $_POST['golongan'];
$lembur_per_jam = 3000;
$batas_jam = 48;

switch ($golongan) {
    case "A": $upah_per_jam = 4000; 
        break;
    case "B": $upah_per_jam = 5000; 
        break;
    case "C": $upah_per_jam = 6000; 
        break;
    case "D": $upah_per_jam = 7500; 
        break;
    default: $upah_per_jam = 0;
}

if ($jam <= $batas_jam) {
    $total_upah = $jam * $upah_per_jam;
} else {
    $lembur = $jam - $batas_jam;
    $total_upah = ($batas_jam * $upah_per_jam) + ($lembur * $lembur_per_jam);
}

echo "<p>Golongan: $golongan</p>";
echo "<p>Jam kerja: $jam jam</p>";
echo "<p>Total upah: Rp " . number_format($total_upah, 0, ',', '.') . "</p>";
?>

</body>
</html>
