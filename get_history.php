<?php
include 'koneksi.php';

$range = $_GET['range'] ?? '1h';

switch ($range) {
  case '1h':
    $interval = '1 HOUR';
    break;
  case '1d':
    $interval = '1 DAY';
    break;
  case '3d':
    $interval = '3 DAY';
    break;
  case '7d':
    $interval = '7 DAY';
    break;
  default:
    $interval = '1 HOUR';
    break;
}

$query = "SELECT waktu, suhu, kelembaban, ppm FROM data_sensor 
          WHERE waktu >= NOW() - INTERVAL $interval 
          ORDER BY waktu ASC";
$result = mysqli_query($conn, $query);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>
