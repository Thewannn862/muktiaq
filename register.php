<?php
session_start();

// Kalau sudah login, ga usah bisa register lagi
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validasi sederhana
    if ($nama === '' || $email === '' || $password === '') {
        echo "<script>alert('Semua field wajib diisi.');window.location='register.php';</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Format email tidak valid.');window.location='register.php';</script>";
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Cek dulu apakah email sudah ada
    $checkSql  = "SELECT id FROM users WHERE email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult && $checkResult->num_rows > 0) {
        // Email sudah dipakai
        echo "<script>alert('Email sudah terdaftar!');window.location='register.php';</script>";
        exit;
    }

    // Kalau belum ada, insert user baru
    $sql  = "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nama, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Registrasi berhasil! Silakan login.');window.location='login.php';</script>";
    } else {
        // Kalau ada error lain (DB error)
        echo "<script>alert('Terjadi kesalahan saat registrasi.');window.location='register.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Monitoring Kualitas Udara</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-container">
    <h2>Register</h2>
    <form method="POST" action="">
      <input type="text" name="name" placeholder="Nama Lengkap" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
