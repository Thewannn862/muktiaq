<?php
// api/air_quality.php

// ====== Konfigurasi MySQL ======
$DB_HOST = '127.0.0.1';
$DB_NAME = 'monitoring_udara';
$DB_USER = 'root';          // ganti sesuai servermu
$DB_PASS = 'anshory2002';              // ganti sesuai servermu
$DB_CHARSET = 'utf8mb4';

// ====== Header CORS & JSON ======
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  header('Access-Control-Allow-Methods: POST, OPTIONS');
  header('Access-Control-Allow-Headers: Content-Type, Authorization');
  http_response_code(204);
  exit;
}

try {
  $pdo = new PDO(
    "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET",
    $DB_USER,
    $DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => 'DB connection failed', 'detail' => $e->getMessage()]);
  exit;
}

// ====== Baca input ======
$raw = file_get_contents('php://input');
$body = json_decode($raw, true) ?: [];
$userQuestion = $body['user_question'] ?? '';
$ts = trim((string)($body['ts'] ?? ''));

// ====== Helper status PPM ======
function ppmStatus($ppm) {
  if (!is_numeric($ppm)) return ['Tidak Diketahui', 'unknown'];

  $ppm = (float)$ppm;
  if ($ppm >= 350 && $ppm <= 450)      return ['Baik',         'baik'];
  if ($ppm >= 451 && $ppm <= 1000)     return ['Sedang',       'sedang'];
  if ($ppm >= 1001 && $ppm <= 2000)    return ['Tidak Sehat',  'tidak-sehat'];
  if ($ppm >= 2001 && $ppm <= 5000)    return ['Buruk',        'buruk'];
  if ($ppm > 5000)                     return ['Sangat Buruk', 'sangat-buruk'];
  return ['Tidak Diketahui', 'unknown'];
}

// ====== Query data ======
$row = null;

try {
  if ($ts === '') {
    // 1) Terbaru
    $stmt = $pdo->query("
      SELECT suhu, kelembaban, ppm, waktu
      FROM data_sensor
      ORDER BY waktu DESC
      LIMIT 1
    ");
    $row = $stmt->fetch();
  } else {
    // 2) Exact match dulu
    $stmt = $pdo->prepare("
      SELECT suhu, kelembaban, ppm, waktu
      FROM data_sensor
      WHERE waktu = :ts
      LIMIT 1
    ");
    $stmt->execute([':ts' => $ts]);
    $row = $stmt->fetch();

    // 3) Kalau kosong, ambil yang terdekat ±1 jam
    if (!$row) {
      $stmt = $pdo->prepare("
        SELECT suhu, kelembaban, ppm, waktu,
               ABS(TIMESTAMPDIFF(SECOND, waktu, :ts)) AS diff_sec
        FROM data_sensor
        WHERE waktu BETWEEN (:ts - INTERVAL 1 HOUR) AND (:ts + INTERVAL 1 HOUR)
        ORDER BY diff_sec ASC
        LIMIT 1
      ");
      $stmt->execute([':ts' => $ts]);
      $row = $stmt->fetch();
    }
  }
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Query failed', 'detail' => $e->getMessage()]);
  exit;
}

// ====== Bentuk jawaban ======
if (!$row) {
  echo json_encode([
    'reply' => 'Data tidak ditemukan untuk waktu yang diminta.',
    'found' => false,
    'question' => $userQuestion,
  ]);
  exit;
}

list($statusText, $statusClass) = ppmStatus($row['ppm']);

$reply = "Pada {$row['waktu']}, kualitas udara berstatus {$statusText} (PPM {$row['ppm']}). "
       . "Suhu tercatat {$row['suhu']} °C dan kelembaban {$row['kelembaban']}%.";

echo json_encode([
  'reply'        => $reply,
  'found'        => true,
  'data'         => $row,               // {suhu, kelembaban, ppm, waktu}
  'statusText'   => $statusText,        // e.g. "Baik"
  'statusClass'  => $statusClass,       // e.g. "baik"
  'question'     => $userQuestion
]);
