<?php
include 'koneksi.php';

$suhu = $_POST['suhu'] ?? $_GET['suhu'] ?? null;
$kelembaban = $_POST['kelembaban'] ?? $_GET['kelembaban'] ?? null;
$ppm = $_POST['ppm'] ?? $_GET['ppm'] ?? null;

if ($suhu !== null && $kelembaban !== null && $ppm !== null) {
    $query = "INSERT INTO data_sensor (suhu, kelembaban, ppm) VALUES ('$suhu', '$kelembaban', '$ppm')";
    mysqli_query($conn, $query);
    echo "Data berhasil disimpan.";
} else {
    echo "Data tidak lengkap.";
}
?>
