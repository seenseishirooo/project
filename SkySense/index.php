<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SkySense Dashboard</title>
  <link rel="icon" type="image/png" href="favicon.png">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- CSS -->
  <link rel="stylesheet" href="style.css" />

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <main class="dashboard-shell">
    <!-- HEADER -->
    <header class="header">
      <div class="header-main">
        <div class="header-title-row">
          <h1>SkySense Dashboard</h1>
          <div class="header-badge">
            <span class="header-badge-dot"></span>
            LIVE
          </div>
        </div>
        <p class="header-subtitle">
          Real-time environmental monitoring IoT weather station.
        </p>
      </div>
      <div class="header-meta">
        <span><span class="dot"></span> Politeknik Negeri Semarang</span>
        <span>Updated: <span id="lastUpdated">–</span></span>
      </div>
    </header>
    <div class="rain-strip">
      <span class="rain-label">Rain probability</span>
      <span class="rain-pill" id="aiStatus">–</span>
    </div>
    <!-- MAIN CONTENT -->
    <section class="content">
      <!-- LEFT COLUMN: CARDS -->
      <section class="cards">
        <!-- Temperature Card -->
        <article class="card">
          <div class="card-header-row">
            <div class="card-title-block">
              <span class="card-title">Temperature</span>
              <span class="card-subtitle">Ambient air</span>
            </div>
            <span class="card-status">
              <span class="card-status-dot"></span>
              Sensor online
            </span>
          </div>
          <div class="card-main">
            <div class="card-value-block">
              <span class="card-value" id="tempValue">27.4°C</span>
              <span class="card-unit">Comfort range 22–30°C</span>
              <span class="card-meta" id="tempMeta">Feels slightly warm</span>
            </div>
            <canvas id="tempSparkline" class="mini-sparkline"></canvas>
          </div>
          <div class="range-bar-wrapper">
            <div class="range-labels">
              <span>Low</span>
              <span>High</span>
            </div>
            <div class="range-bar">
              <div class="range-fill" id="tempRangeFill"></div>
              <div class="range-indicator" id="tempRangeIndicator"></div>
            </div>
          </div>
        </article>

        <!-- Humidity Card -->
        <article class="card">
          <div class="card-header-row">
            <div class="card-title-block">
              <span class="card-title">Humidity</span>
              <span class="card-subtitle">Relative</span>
            </div>
            <span class="card-status">
              <span class="card-status-dot"></span>
              Sensor online
            </span>
          </div>
          <div class="card-main">
            <div class="card-value-block">
              <span class="card-value" id="humiValue">64%</span>
              <span class="card-unit">Ideal 40–70%</span>
              <span class="card-meta" id="humiMeta">Within acceptable range</span>
            </div>
            <canvas id="humiSparkline" class="mini-sparkline"></canvas>
          </div>
          <div class="range-bar-wrapper">
            <div class="range-labels">
              <span>Dry</span>
              <span>Humid</span>
            </div>
            <div class="range-bar">
              <div class="range-fill" id="humiRangeFill"></div>
              <div class="range-indicator" id="humiRangeIndicator"></div>
            </div>
          </div>
        </article>

        <!-- Light Card -->
        <article class="card">
          <div class="card-header-row">
            <div class="card-title-block">
              <span class="card-title">Rain (API)</span>
              <span class="card-subtitle">External weather service</span>
            </div>
            <span class="card-status">
              <span class="card-status-dot offline" id="apiStatusDot"></span>
              <span id="apiStatusText">API offline</span>
            </span>
          </div>

          <div class="card-main">
            <div class="card-value-block">
              <span class="card-value" id="apiConditionIcon">–</span>
              <span class="card-unit" id="apiConditionMain">No data</span>
              <span class="card-meta" id="apiConditionMeta">Waiting for API…</span>
            </div>
            <canvas id="rainSparkline" class="mini-sparkline"></canvas>
          </div>

          <div class="range-bar-wrapper">
            <div class="range-labels">
              <span>Dry</span>
              <span>Rainy</span>
            </div>
            <div class="range-bar">
              <div class="range-fill" id="rainRangeFill"></div>
              <div class="range-indicator" id="rainRangeIndicator"></div>
            </div>
          </div>
        </article>

        <!-- Pressure Card -->
        <article class="card">
          <div class="card-header-row">
            <div class="card-title-block">
              <span class="card-title">Pressure</span>
              <span class="card-subtitle">Sea-level</span>
            </div>
            <span class="card-status">
              <span class="card-status-dot"></span>
              Sensor online
            </span>
          </div>
          <div class="card-main">
            <div class="card-value-block">
              <span class="card-value" id="pressValue">1007 hPa</span>
              <span class="card-unit">Normal 1000–1020 hPa</span>
              <span class="card-meta" id="pressMeta">Stable atmospheric pressure</span>
            </div>
            <canvas id="pressSparkline" class="mini-sparkline"></canvas>
          </div>
          <div class="range-bar-wrapper">
            <div class="range-labels">
              <span>Low</span>
              <span>High</span>
            </div>
            <div class="range-bar">
              <div class="range-fill" id="pressRangeFill"></div>
              <div class="range-indicator" id="pressRangeIndicator"></div>
            </div>
          </div>
        </article>
      </section>

      <!-- RIGHT COLUMN: CHART -->
      <section class="right-column">
        <article class="chart-card">
          <div class="chart-card-header">
            <div class="chart-card-title-block">
              <span class="chart-card-title">24-Hour Trend</span>
              <span class="chart-card-subtitle">
                Last 24 readings from your IoT weather station.
              </span>
            </div>
            <div class="chip-row">
              <div class="chip accent">
                <span class="chip-dot"></span>
                Temperature & Humidity
              </div>
            </div>
          </div>

          <div class="chart-wrapper">
            <canvas id="mainChart"></canvas>
          </div>

          <div class="chart-summary-row">
            <div class="summary-pill-row">
              <div class="summary-pill">
              <span>Min</span>
              <strong id="minTempLabel">-</strong>
            </div>
            <div class="summary-pill">
              <span>Max</span>
              <strong id="maxTempLabel">-</strong>
            </div>
            <div class="summary-pill">
              <span>Avg</span>
              <strong id="avgTempLabel">-</strong>
            </div>
            <div class="summary-change">
              Last hour:
              <span id="changeTempLabel">-</span>
            </div>
          </div>
        </article>

        <div class="footer-row">
          <span>
            <span class="footer-dot-live"></span>
            SkySense Alert Connected For Telegram Notification
          </span>
          <!-- <span>
            Alert For Notification Telegram
          </span> -->
        </div>
      </section>
    </section>
  </main>

  <!-- APP JS -->
  <script src="app.js"></script>
</body>
</html>
