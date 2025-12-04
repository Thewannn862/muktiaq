<?php
$host = "localhost";
$user = "root";
$pass = "anshory2002";
$db   = "monitoring_udara";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
