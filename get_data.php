<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (isset($_GET['suhu']) && isset($_GET['kelembaban']) && isset($_GET['ppm'])) {
    $suhu = mysqli_real_escape_string($conn, $_GET['suhu']);
    $kelembaban = mysqli_real_escape_string($conn, $_GET['kelembaban']);
    $ppm = mysqli_real_escape_string($conn, $_GET['ppm']);

    $sql = "INSERT INTO data_sensor (suhu, kelembaban, ppm, waktu) 
            VALUES ('$suhu', '$kelembaban', '$ppm', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Data masuk ke DB"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
    exit;
}

$data = [];
$q1 = mysqli_query($conn, "SELECT * FROM data_sensor ORDER BY id DESC LIMIT 1");
$data['latest'] = mysqli_fetch_assoc($q1);

$q2 = mysqli_query($conn, "SELECT * FROM data_sensor ORDER BY id DESC LIMIT 10");
$data['list'] = [];

while ($row = mysqli_fetch_assoc($q2)) {
  $data['list'][] = $row;
}

echo json_encode($data);
?>
