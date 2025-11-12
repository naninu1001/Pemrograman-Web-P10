<?php
$tahun = $_POST['tahun'];
if ($tahun % 4 != 0){
    echo "Tahun bukan Tahun Kabisat <br/>";
}
else {
    echo "Tahun Adalah Tahun Kabisat <br/>";
}
echo "Tahun yang dimasukkan adalah ".$tahun;
?>
