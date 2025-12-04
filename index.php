<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Monitoring Kualitas Udara</title>
  <link rel="stylesheet" href="style.css"/>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />
</head>
<body>
  <div class="layouts">
    <!-- TOPBAR -->
    <section class="topbar">
      <h3>MONITORING KUALITAS UDARA</h3>
      <a href="logout.php" class="logout-btn">Logout</a>
    </section>

    <!-- KARTU NILAI REALTIME -->
    <section class="items">
      <div class="item">
        <div class="card" style="display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center;">
          <h4>Suhu</h4>
          <i class="fa-solid fa-temperature-three-quarters fa-2x"></i>
          <p class="value" id="suhuValue">-- °C</p>
        </div>

        <div class="card" style="display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center;">
          <h4>Kelembaban</h4>
          <i class="fa-solid fa-droplet fa-2x"></i>
          <p class="value" id="kelembabanValue">-- %</p>
        </div>

        <div class="card" style="display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center;">
          <h4>PPM</h4>
          <i class="fa-solid fa-wind fa-2x"></i>
          <p class="value" id="ppmValue">--</p>
          <p id="ppmStatus" class="status">--</p>
        </div>
      </div>

      <!-- TABEL DATA TERBARU -->
      <div class="table-wrapper">
        <h4 style="text-align: center;">Data Terbaru</h4>
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Waktu</th>
              <th>Suhu</th>
              <th>Kelembaban</th>
              <th>PPM</th>
            </tr>
          </thead>
          <tbody id="dataTable"></tbody>
        </table>
      </div>
    </section>

    <!-- BOTTOM NAV -->
    <section class="bottombar">
      <ul>
        <li><a href="index.php"><i class="fa-solid fa-home"></i></a></li>
        <li><a href="history.php"><i class="fa-solid fa-history"></i></a></li>
        <li><a href="chatbot.html"><i class="fa-solid fa-robot"></i></a></li>
      </ul>
    </section>
  </div>

  <script src="script.js"></script>
</body>
</html>
