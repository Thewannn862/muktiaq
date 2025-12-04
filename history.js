let chartSuhu, chartKelembaban, chartPPM;

function fetchAndRender(range) {
  $.getJSON("get_history.php?range=" + range, function(data) {
    const waktu = data.map(d => d.waktu);
    const suhu = data.map(d => parseFloat(d.suhu));
    const kelembaban = data.map(d => parseFloat(d.kelembaban));
    const ppm = data.map(d => parseFloat(d.ppm));

    if (chartSuhu) {
      chartSuhu.data.labels = waktu;
      chartSuhu.data.datasets[0].data = suhu;
      chartSuhu.update();
      chartKelembaban.data.labels = waktu;
      chartKelembaban.data.datasets[0].data = kelembaban;
      chartKelembaban.update();
      chartPPM.data.labels = waktu;
      chartPPM.data.datasets[0].data = ppm;
      chartPPM.update();
    } else {
      chartSuhu = new Chart(document.getElementById("chartSuhu"), {
        type: 'line',
        data: {
          labels: waktu,
          datasets: [{
            label: "Suhu (°C)",
            data: suhu,
            borderColor: "#007bff",
            backgroundColor: "rgba(0, 123, 255, 0.2)",
            fill: true,
            tension: 0.3
          }]
        }
      });

      chartKelembaban = new Chart(document.getElementById("chartKelembaban"), {
        type: 'line',
        data: {
          labels: waktu,
          datasets: [{
            label: "Kelembaban (%)",
            data: kelembaban,
            borderColor: "#28a745",
            backgroundColor: "rgba(40, 167, 69, 0.2)",
            fill: true,
            tension: 0.3
          }]
        }
      });

      chartPPM = new Chart(document.getElementById("chartPPM"), {
        type: 'line',
        data: {
          labels: waktu,
          datasets: [{
            label: "PPM",
            data: ppm,
            borderColor: "#dc3545",
            backgroundColor: "rgba(220, 53, 69, 0.2)",
            fill: true,
            tension: 0.3
          }]
        }
      });
    }
  });
}

$(document).ready(function() {
  const defaultRange = $("#range").val();
  fetchAndRender(defaultRange);

  $("#range").on("change", function() {
    const selected = $(this).val();
    fetchAndRender(selected);
  });
});
