$(document).ready(function () {
  function fetchData() {
    $.getJSON('get_data.php', function (data) {
      $('#suhuValue').text(data.latest.suhu + ' °C');
      $('#kelembabanValue').text(data.latest.kelembaban + ' %');
      $('#ppmValue').text(data.latest.ppm + ' PPM');

      // ===== Tambahin indikator status PPM =====
      let ppm = parseFloat(data.latest.ppm);
      let statusText = "";
      let statusClass = "";

      if (ppm >= 350 && ppm <= 450) {
        statusText = "Baik"; statusClass = "baik";
      } else if (ppm >= 451 && ppm <= 1000) {
        statusText = "Sedang"; statusClass = "sedang";
      } else if (ppm >= 1001 && ppm <= 2000) {
        statusText = "Tidak Sehat"; statusClass = "tidak-sehat";
      } else if (ppm >= 2001 && ppm <= 5000) {
        statusText = "Buruk"; statusClass = "buruk";
      } else if (ppm > 5000) {
        statusText = "Sangat Buruk"; statusClass = "sangat-buruk";
      } else {
        statusText = "Tidak Diketahui";
      }

      $("#ppmStatus")
        .text(statusText)
        .removeClass()
        .addClass("status " + statusClass);
      // =========================================

      let tableHTML = '';
      $.each(data.list, function (i, row) {
        tableHTML += `<tr>
          <td>${i + 1}</td>
          <td>${row.waktu}</td>
          <td>${row.suhu} °C</td>
          <td>${row.kelembaban} %</td>
          <td>${row.ppm} PPM</td>
        </tr>`;
      });
      $('#dataTable').html(tableHTML);
    });
  }

  fetchData();
  setInterval(fetchData, 1000);
});
