<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Histori Monitoring</title>
  <link rel="stylesheet" href="style.css"/>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
  <div class="layouts">
    <section class="topbar">
    <h3 style="display:inline;">HISTORY MONITORING</h3>
    <a href="logout.php" class="logout-btn" style="float:right; margin-right:15px;">Logout</a>
    </section>

    <section class="items">
      <div style="text-align: center; margin-bottom: 20px;">
        <label for="range">Pilih Periode: </label>
        <select id="range" style="padding: 5px 10px;">
          <option value="1h">1 Jam Terakhir</option>
          <option value="1d">1 Hari Terakhir</option>
          <option value="3d">3 Hari Terakhir</option>
          <option value="7d">7 Hari Terakhir</option>
        </select>
      </div>

      <div class="chart-container">
        <canvas id="chartSuhu"></canvas>
      </div>
      <div class="chart-container">
        <canvas id="chartKelembaban"></canvas>
      </div>
      <div class="chart-container">
        <canvas id="chartPPM"></canvas>
      </div>
    </section>

    <section class="bottombar">
      <ul>
        <li><a href="index.php"><i class="fa-solid fa-home"></i></a></li>
        <li><a href="history.php"><i class="fa-solid fa-history"></i></a></li>
        <li><a href="chatbot.html"><i class="fa-solid fa-robot"></i></a></li>
      </ul>
    </section>
  </div>

  <script src="history.js"></script>
</body>
</html>
