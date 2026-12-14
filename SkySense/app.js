console.log("APP.JS LOADED!!!!");

const API_URL = "https://skysense.flowfuse.cloud/api/weather/latest";
const HISTORY_URL  = "https://skysense.flowfuse.cloud/api/weather/history?hours=24";

// const p = data.prediction || {}; // hasil AI (kalau ada)

// const aiStatusEl = document.getElementById("aiStatus");
// if (aiStatusEl && p.category) {
//   aiStatusEl.textContent = `${p.category} (${(p.probability * 100).toFixed(0)}%)`;
// }

// global arrays untuk chart
let labels = [];
let tempSeries = [];
let humiSeries = [];
let mainChart = null;
const MAX_POINTS = 1440; // 24 jam @ 1 menit
 // jumlah titik maksimum di grafik

// ---------- HELPER FUNKSI KECIL ----------

// aman buat .toFixed
function fmt(v, digits = 1, suffix = "") {
  if (typeof v !== "number" || isNaN(v)) return "-";
  return v.toFixed(digits) + suffix;
}

function getMinMaxAvg(arr) {
  const nums = (arr || []).map(Number).filter(v => Number.isFinite(v));
  if (nums.length === 0) return { min: "-", max: "-", avg: "-" };

  const min = Math.min(...nums);
  const max = Math.max(...nums);
  const avg = nums.reduce((a, b) => a + b, 0) / nums.length;

  return {
    min: min.toFixed(1),
    max: max.toFixed(1),
    avg: avg.toFixed(1),
  };
}

// range bar helper
function setRange(idFill, idIndicator, percent) {
  const fill = document.getElementById(idFill);
  const indicator = document.getElementById(idIndicator);
  if (!fill || !indicator) return;
  const clamped = Math.min(100, Math.max(0, percent));
  fill.style.width = clamped + "%";
  indicator.style.left = clamped + "%";
}

// ---------- AMBIL DATA DARI SERVER ----------
async function loadHistory() {
  try {
    const res = await fetch(HISTORY_URL + "?hours=24");
    const data = await res.json();

    if (!data.ok) return;

    const rows = data.history || [];
    // urutkan dari data lama → terbaru
    rows.sort((a, b) => Date.parse(a.ts) - Date.parse(b.ts));

    // batasi hanya MAX_POINTS terakhir (24 jam)
    rows.splice(0, Math.max(0, rows.length - MAX_POINTS));
    console.log("HISTORY count:", rows.length);
    console.log("HISTORY sample:", rows[0]);

    // reset array
    labels = [];
    tempSeries = [];
    humiSeries = [];

    rows.forEach((r) => {
      // pastikan pakai r (row), bukan s
      const t = new Date(r.ts);
      const label = t.toLocaleString("id-ID", { day:"2-digit", month:"2-digit", hour:"2-digit", minute:"2-digit" });

      const temp = Number(r.temp);
      const humi = Number(r.humi);

      // skip data invalid biar ga jadi NaN
      if (!Number.isFinite(temp) || !Number.isFinite(humi)) return;

      labels.push(label);
      tempSeries.push(temp);
      humiSeries.push(humi);
    });

    if (mainChart) {
      mainChart.data.labels = labels;
      mainChart.data.datasets[0].data = tempSeries;
      mainChart.data.datasets[1].data = humiSeries;
      mainChart.update();
    }

    // update min/max/avg dari history
    const tempSummary = getMinMaxAvg(tempSeries);
    const minTempLabel = document.getElementById("minTempLabel");
    const maxTempLabel = document.getElementById("maxTempLabel");
    const avgTempLabel = document.getElementById("avgTempLabel");

    if (minTempLabel) minTempLabel.textContent = tempSummary.min === "-" ? "-" : tempSummary.min + "°C";
    if (maxTempLabel) maxTempLabel.textContent = tempSummary.max === "-" ? "-" : tempSummary.max + "°C";
    if (avgTempLabel) avgTempLabel.textContent = tempSummary.avg === "-" ? "-" : tempSummary.avg + "°C";
  } catch (err) {
    console.error("Gagal load history:", err);
  }
}

async function fetchSensorData() {
  try {
    const res = await fetch(API_URL);
    const data = await res.json();
    console.log("Data dari server:", data);

    if (!data.ok) {
      console.log("Belum ada data sensor:", data.message);
      return;
    }

    const s = data.sensor;      // dari ESP32
    const a = data.api || {};   // ringkasan Weather API (kalau ada)
    const p = data.prediction || {}; // hasil AI (kalau ada)

    // === RAIN API CONDITION CARD ===
    const apiStatusDot  = document.getElementById("apiStatusDot");
    const apiStatusText = document.getElementById("apiStatusText");
    const condIconEl    = document.getElementById("apiConditionIcon");
    const condMainEl    = document.getElementById("apiConditionMain");
    const condMetaEl    = document.getElementById("apiConditionMeta");

    // kalau objek a ada isi → anggap API online
    if (a && typeof a.condition === "string") {
      if (apiStatusDot) {
        apiStatusDot.classList.remove("offline");
        apiStatusDot.classList.add("online");
      }
      if (apiStatusText) apiStatusText.textContent = "API online";

      // mapping kondisi ke icon
      let icon = "☁️";
      let meta = "Overcast or cloudy";

      const cond = a.condition || "";

      if (cond.includes("Rain")) {
        icon = "🌧️";
        meta = "Rain detected by API";
      } else if (cond.includes("Thunder")) {
        icon = "⛈️";
        meta = "Thunderstorm risk";
      } else if (cond.includes("Clear")) {
        icon = "☀️";
        meta = "Clear sky";
      } else if (cond.includes("Drizzle")) {
        icon = "🌦️";
        meta = "Light rain / drizzle";
      }

      if (condIconEl)  condIconEl.textContent  = icon;
      if (condMainEl)  condMainEl.textContent  = cond || "Unknown";
      if (condMetaEl)  condMetaEl.textContent  = meta;

      // pakai isRain (0/1) + probability model (kalau ada) buat range Dry/Rainy
      const prob = typeof p.probability === "number" ? p.probability : 0;
      const base = a.isRain ? 0.7 : 0.3; // geser dikit ke kanan kalau API bilang Rain
      const percent = Math.min(100, Math.max(0, (base + prob) * 100));

      setRange("rainRangeFill", "rainRangeIndicator", percent);

    } else {
      // API offline / belum ada data
      if (apiStatusDot) {
        apiStatusDot.classList.remove("online");
        apiStatusDot.classList.add("offline");
      }
      if (apiStatusText) apiStatusText.textContent = "API offline";
      if (condIconEl)  condIconEl.textContent  = "–";
      if (condMainEl)  condMainEl.textContent  = "No data";
      if (condMetaEl)  condMetaEl.textContent  = "Waiting for API…";
      setRange("rainRangeFill", "rainRangeIndicator", 0);
    }

    // ---------- UPDATE KARTU UTAMA ----------
    const tempValueEl = document.getElementById("tempValue");
    const humiValueEl = document.getElementById("humiValue");
    const pressValueEl = document.getElementById("pressValue");

    if (tempValueEl) tempValueEl.textContent = fmt(s.temp, 1, "°C");
    if (humiValueEl) humiValueEl.textContent = fmt(s.humi, 0, "%");
    if (pressValueEl) pressValueEl.textContent = fmt(s.press, 1, " hPa");

    // meta sederhana
    const tempMetaEl = document.getElementById("tempMeta");
    const humiMetaEl = document.getElementById("humiMeta");
    const pressMetaEl = document.getElementById("pressMeta");

    if (tempMetaEl) {
      tempMetaEl.textContent =
        s.temp > 30 ? "Quite warm" :
        s.temp < 22 ? "Cool" :
        "Comfortable";
    }

    if (humiMetaEl) {
      humiMetaEl.textContent =
        s.humi > 70 ? "High humidity" :
        s.humi < 40 ? "Dry" :
        "Within acceptable range";
    }

    if (pressMetaEl) {
      pressMetaEl.textContent = "Live sensor reading";
    }

    // status AI / prediksi (kalau mau dipakai)
    const aiStatusEl = document.getElementById("aiStatus");
    if (aiStatusEl && p.category) {
      aiStatusEl.textContent = `${p.category} (${(p.probability * 100).toFixed(0)}%)`;
    }

    // ---------- UPDATE TIMESTAMP "UPDATED" ----------
    const lastUpdatedEl = document.getElementById("lastUpdated");
    if (lastUpdatedEl) {
      const now = new Date();
      const pad = (n) => String(n).padStart(2, "0");
      lastUpdatedEl.textContent =
        pad(now.getHours()) + ":" +
        pad(now.getMinutes()) + ":" +
        pad(now.getSeconds());
    }

    // ---------- UPDATE DATA SERI UNTUK CHART ----------
    const nowLabel = new Date().toLocaleTimeString("id-ID", {
      hour: "2-digit",
      minute: "2-digit",
    });

    labels.push(nowLabel);
    tempSeries.push(Number(s.temp));
    humiSeries.push(Number(s.humi));

    if (labels.length > MAX_POINTS) {
      labels.shift();
      tempSeries.shift();
      humiSeries.shift();
    }

    // ---------- UPDATE RANGKUMAN MIN / MAX / AVG ----------
    const tempSummary = getMinMaxAvg(tempSeries);

    const minTempLabel = document.getElementById("minTempLabel");
    const maxTempLabel = document.getElementById("maxTempLabel");
    const avgTempLabel = document.getElementById("avgTempLabel");
    const changeTempLabel = document.getElementById("changeTempLabel");

    if (minTempLabel) minTempLabel.textContent = tempSummary.min + "°C";
    if (maxTempLabel) maxTempLabel.textContent = tempSummary.max + "°C";
    if (avgTempLabel) avgTempLabel.textContent = tempSummary.avg + "°C";

    if (minTempLabel) minTempLabel.textContent = tempSummary.min === "-" ? "-" : tempSummary.min + "°C";
    if (maxTempLabel) maxTempLabel.textContent = tempSummary.max === "-" ? "-" : tempSummary.max + "°C";
    if (avgTempLabel) avgTempLabel.textContent = tempSummary.avg === "-" ? "-" : tempSummary.avg + "°C";

    if (changeTempLabel) {
      const a = Number(tempSeries[tempSeries.length - 1]);
      const b = Number(tempSeries[tempSeries.length - 2]);

      if (tempSeries.length < 2 || !Number.isFinite(a) || !Number.isFinite(b)) {
        changeTempLabel.textContent = "–";
        changeTempLabel.classList.remove("up");
        changeTempLabel.classList.remove("down");
      } else {
        const lastChange = a - b;
        const changeText = (lastChange >= 0 ? "+" : "") + lastChange.toFixed(1) + "°C";
        changeTempLabel.textContent = changeText;
        changeTempLabel.classList.toggle("up", lastChange >= 0);
        changeTempLabel.classList.toggle("down", lastChange < 0);
      }
    }

    // ---------- UPDATE RANGE BAR ----------
    const lastTemp = tempSeries[tempSeries.length - 1];
    const lastHumi = humiSeries[humiSeries.length - 1];
    const lastPress = s.press;

    // asumsi range:
    // suhu 10–40°C → kita mapping ke 0–100%
    setRange(
      "tempRangeFill",
      "tempRangeIndicator",
      ((lastTemp - 10) / 30) * 100
    );

    // kelembapan 0–100%
    setRange(
      "humiRangeFill",
      "humiRangeIndicator",
      lastHumi
    );

    // tekanan 980–1040 hPa
    setRange(
      "pressRangeFill",
      "pressRangeIndicator",
      ((lastPress - 980) / 60) * 100
    );

    // ---------- UPDATE LINE CHART ----------
    if (mainChart) {
      mainChart.data.labels = labels;
      mainChart.data.datasets[0].data = tempSeries; // temperature
      mainChart.data.datasets[1].data = humiSeries; // humidity
      mainChart.update();
    }

  } catch (err) {
    console.error("Gagal ambil data dari API:", err);
  }
}

// ---------- INISIALISASI SAAT HALAMAN SIAP ----------
window.addEventListener("DOMContentLoaded", async () => {
  const ctx = document.getElementById("mainChart").getContext("2d");

  mainChart = new Chart(ctx, {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Temperature (°C)",
          data: tempSeries,
          tension: 0.4,
          borderWidth: 2,
          pointRadius: 0,
          borderColor: "#38bdf8",
          backgroundColor: "rgba(56, 189, 248, 0.18)",
          fill: true,
        },
        {
          label: "Humidity (%)",
          data: humiSeries,
          tension: 0.4,
          borderWidth: 1.6,
          pointRadius: 0,
          borderColor: "rgba(148, 163, 184, 0.9)",
          backgroundColor: "rgba(148, 163, 184, 0.12)",
          fill: false,
          borderDash: [4, 3],
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          mode: "index",
          intersect: false,
        },
      },
      interaction: {
        mode: "index",
        intersect: false,
      },
      scales: {
        x: {
          ticks: { maxTicksLimit: 6 },
        },
        y: {
          // range khusus suhu biar kelihatan
          min: 15,
          max: 100,
          ticks: {
            stepSize: 5,
          },
        },
      },
    },
  });

  // ① isi chart dari history dulu (WAJIB)
  await loadHistory();

  // ② baru realtime jalan
  await fetchSensorData();
  setInterval(fetchSensorData, 60000); // kalau kamu pilih 1 menit
});
