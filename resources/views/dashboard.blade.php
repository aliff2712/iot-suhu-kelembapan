<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard IoT — Monitoring Suhu & Kelembapan</title>
    <meta name="description" content="Dashboard monitoring suhu dan kelembapan IoT dengan alert Telegram realtime">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --bg-primary: #0f1117;
            --bg-secondary: #1a1d2e;
            --bg-card: rgba(26, 29, 46, 0.7);
            --border-card: rgba(255, 255, 255, 0.06);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --accent-blue: #3b82f6;
            --accent-cyan: #06b6d4;
            --accent-green: #10b981;
            --accent-amber: #f59e0b;
            --accent-red: #ef4444;
            --accent-purple: #8b5cf6;
            --gradient-blue: linear-gradient(135deg, #3b82f6, #06b6d4);
            --gradient-green: linear-gradient(135deg, #10b981, #06b6d4);
            --gradient-amber: linear-gradient(135deg, #f59e0b, #ef4444);
            --gradient-purple: linear-gradient(135deg, #8b5cf6, #3b82f6);
            --shadow-glow: 0 0 30px rgba(59, 130, 246, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at 20% 50%, rgba(59, 130, 246, 0.08) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(139, 92, 246, 0.06) 0%, transparent 50%),
                        radial-gradient(ellipse at 50% 80%, rgba(6, 182, 212, 0.05) 0%, transparent 50%);
            animation: bgShift 20s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes bgShift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(-2%, -1%) rotate(1deg); }
            66% { transform: translate(1%, 2%) rotate(-1deg); }
        }

        /* Layout */
        .container {
            position: relative;
            z-index: 1;
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px 20px;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--gradient-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.3);
        }

        .header h1 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #f1f5f9, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 100px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            font-size: 13px;
            font-weight: 500;
            color: var(--accent-green);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent-green);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            50% { opacity: 0.7; box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        }

        .threshold-badge {
            padding: 8px 16px;
            border-radius: 100px;
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.2);
            font-size: 13px;
            font-weight: 500;
            color: var(--accent-amber);
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-glow);
        }

        .card:hover::before {
            opacity: 1;
        }

        .card-suhu::before { background: var(--gradient-amber); }
        .card-kelembapan::before { background: var(--gradient-blue); }
        .card-lokasi::before { background: var(--gradient-green); }
        .card-alert::before { background: var(--gradient-purple); }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .card-suhu .card-icon { background: rgba(245, 158, 11, 0.15); }
        .card-kelembapan .card-icon { background: rgba(59, 130, 246, 0.15); }
        .card-lokasi .card-icon { background: rgba(16, 185, 129, 0.15); }
        .card-alert .card-icon { background: rgba(139, 92, 246, 0.15); }

        .card-value {
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }

        .card-suhu .card-value { color: var(--accent-amber); }
        .card-kelembapan .card-value { color: var(--accent-blue); }
        .card-lokasi .card-value { color: var(--accent-green); font-size: 18px; font-weight: 600; }
        .card-alert .card-value { color: var(--accent-purple); }

        .card-value .unit {
            font-size: 16px;
            font-weight: 500;
            opacity: 0.7;
        }

        .card-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        .card-value.alert-danger {
            color: var(--accent-red) !important;
            animation: alertBlink 1.5s ease-in-out infinite;
        }

        @keyframes alertBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        /* Stats Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-card);
            border-radius: 14px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-avg .stat-icon { background: rgba(59, 130, 246, 0.15); }
        .stat-max .stat-icon { background: rgba(239, 68, 68, 0.15); }
        .stat-min .stat-icon { background: rgba(6, 182, 212, 0.15); }

        .stat-info {
            flex: 1;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
        }

        .stat-avg .stat-value { color: var(--accent-blue); }
        .stat-max .stat-value { color: var(--accent-red); }
        .stat-min .stat-value { color: var(--accent-cyan); }

        /* Chart Section */
        .chart-section {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 16px;
            font-weight: 600;
        }

        .chart-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .chart-legend {
            display: flex;
            gap: 16px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* Telegram Info */
        .telegram-info {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-card);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .telegram-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0088cc, #00c6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
            box-shadow: 0 4px 20px rgba(0, 136, 204, 0.3);
        }

        .telegram-text h3 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .telegram-text p {
            font-size: 13px;
            color: var(--text-secondary);
            line-height: 1.5;
        }

        .telegram-status {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 500;
            flex-shrink: 0;
        }

        .telegram-status.active {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: var(--accent-green);
        }

        .telegram-status.inactive {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: var(--accent-red);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 24px 0 12px;
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Update indicator */
        .update-indicator {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 18px;
            border-radius: 100px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-card);
            font-size: 12px;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .update-indicator.refreshing {
            border-color: rgba(59, 130, 246, 0.3);
            color: var(--accent-blue);
        }

        .spinner {
            width: 14px;
            height: 14px;
            border: 2px solid transparent;
            border-top-color: var(--accent-blue);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        .update-indicator.refreshing .spinner {
            display: block;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cards-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .container { padding: 16px 12px; }
            .header { margin-bottom: 20px; }
            .header h1 { font-size: 20px; }
            .cards-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stats-row { grid-template-columns: 1fr; gap: 12px; }
            .card { padding: 18px; }
            .card-value { font-size: 26px; }
            .chart-container { height: 220px; }
            .telegram-info { flex-direction: column; text-align: center; }
            .telegram-status { margin-left: 0; }
            .header-right { flex-wrap: wrap; }
        }

        @media (max-width: 480px) {
            .cards-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="header-icon">🌡</div>
                <div>
                    <h1>IoT Dashboard</h1>
                    <p>Monitoring Suhu & Kelembapan Realtime</p>
                </div>
            </div>
            <div class="header-right">
                <div class="status-badge">
                    <span class="status-dot"></span>
                    <span>Live</span>
                </div>
                <div class="threshold-badge">
                    ⚡ Threshold: {{ $threshold }}°C
                </div>
            </div>
        </header>

        <!-- Main Cards -->
        <div class="cards-grid">
            <div class="card card-suhu">
                <div class="card-header">
                    <span class="card-label">Suhu Saat Ini</span>
                    <div class="card-icon">🌡</div>
                </div>
                <div class="card-value" id="suhu-value">
                    {{ $suhuTerakhir ? number_format($suhuTerakhir->suhu, 1) : '—' }}<span class="unit">°C</span>
                </div>
                <div class="card-sub" id="suhu-time">
                    {{ $suhuTerakhir ? $suhuTerakhir->created_at->diffForHumans() : 'Belum ada data' }}
                </div>
            </div>

            <div class="card card-kelembapan">
                <div class="card-header">
                    <span class="card-label">Kelembapan</span>
                    <div class="card-icon">💧</div>
                </div>
                <div class="card-value" id="kelembapan-value">
                    {{ $suhuTerakhir && $suhuTerakhir->kelembaban ? number_format($suhuTerakhir->kelembaban, 1) : '—' }}<span class="unit">%</span>
                </div>
                <div class="card-sub" id="kelembapan-sub">Kelembapan relatif</div>
            </div>

            <div class="card card-lokasi">
                <div class="card-header">
                    <span class="card-label">Lokasi Sensor</span>
                    <div class="card-icon">📍</div>
                </div>
                <div class="card-value" id="lokasi-value" style="margin-top: 8px;">
                    {{ $suhuTerakhir->lokasi ?? 'Belum ada data' }}
                </div>
                <div class="card-sub" id="waktu-value">
                    {{ $suhuTerakhir ? $suhuTerakhir->created_at->format('H:i:s') : '—' }}
                </div>
            </div>

            <div class="card card-alert">
                <div class="card-header">
                    <span class="card-label">Alert Hari Ini</span>
                    <div class="card-icon">🔔</div>
                </div>
                <div class="card-value" id="alert-count">
                    {{ $totalAlert }}<span class="unit"> alert</span>
                </div>
                <div class="card-sub">via Telegram Bot</div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="stats-row">
            <div class="stat-card stat-avg">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <div class="stat-label">Rata-Rata Hari Ini</div>
                    <div class="stat-value">{{ $rataRata ? number_format($rataRata, 1) : '—' }}°C</div>
                </div>
            </div>
            <div class="stat-card stat-max">
                <div class="stat-icon">🔺</div>
                <div class="stat-info">
                    <div class="stat-label">Suhu Tertinggi</div>
                    <div class="stat-value">{{ $suhuMaks ? number_format($suhuMaks, 1) : '—' }}°C</div>
                </div>
            </div>
            <div class="stat-card stat-min">
                <div class="stat-icon">🔻</div>
                <div class="stat-info">
                    <div class="stat-label">Suhu Terendah</div>
                    <div class="stat-value">{{ $suhuMin ? number_format($suhuMin, 1) : '—' }}°C</div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="chart-section">
            <div class="chart-header">
                <div>
                    <div class="chart-title">📈 Grafik Histori (1 Jam Terakhir)</div>
                    <div class="chart-subtitle">Data sensor diperbarui otomatis setiap 5 detik</div>
                </div>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #f59e0b;"></span>
                        Suhu (°C)
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #3b82f6;"></span>
                        Kelembapan (%)
                    </div>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="sensorChart"></canvas>
            </div>
        </div>

        <!-- Telegram Info -->
        <div class="telegram-info">
            <div class="telegram-icon">✈️</div>
            <div class="telegram-text">
                <h3>Telegram Bot Alert</h3>
                <p>Notifikasi otomatis dikirim ke Telegram saat suhu melebihi <strong>{{ $threshold }}°C</strong>. Pastikan token bot dan chat ID sudah dikonfigurasi di file <code>.env</code>.</p>
            </div>
            <div class="telegram-status {{ config('iot.telegram_token') ? 'active' : 'inactive' }}">
                <span class="status-dot" style="background: {{ config('iot.telegram_token') ? 'var(--accent-green)' : 'var(--accent-red)' }};"></span>
                {{ config('iot.telegram_token') ? 'Terkonfigurasi' : 'Belum Dikonfigurasi' }}
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            IoT Monitoring Dashboard &middot; Suhu & Kelembapan &middot; Laravel + Blynk + Telegram
        </footer>
    </div>

    <!-- Update indicator -->
    <div class="update-indicator" id="updateIndicator">
        <div class="spinner"></div>
        <span id="updateText">Auto-refresh aktif</span>
    </div>

    <script>
        // ==========================================
        // Chart.js Configuration
        // ==========================================
        const ctx = document.getElementById('sensorChart').getContext('2d');

        const chartGradientSuhu = ctx.createLinearGradient(0, 0, 0, 300);
        chartGradientSuhu.addColorStop(0, 'rgba(245, 158, 11, 0.25)');
        chartGradientSuhu.addColorStop(1, 'rgba(245, 158, 11, 0)');

        const chartGradientKelembapan = ctx.createLinearGradient(0, 0, 0, 300);
        chartGradientKelembapan.addColorStop(0, 'rgba(59, 130, 246, 0.2)');
        chartGradientKelembapan.addColorStop(1, 'rgba(59, 130, 246, 0)');

        const sensorChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Suhu (°C)',
                        data: [],
                        borderColor: '#f59e0b',
                        backgroundColor: chartGradientSuhu,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#0f1117',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Kelembapan (%)',
                        data: [],
                        borderColor: '#3b82f6',
                        backgroundColor: chartGradientKelembapan,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#0f1117',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 17, 23, 0.95)',
                        titleColor: '#f1f5f9',
                        bodyColor: '#94a3b8',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: true,
                        boxPadding: 4,
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.04)', drawBorder: false },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11, family: 'Inter' },
                            maxRotation: 0,
                            maxTicksLimit: 10,
                        }
                    },
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.04)', drawBorder: false },
                        ticks: {
                            color: '#64748b',
                            font: { size: 11, family: 'Inter' },
                        }
                    }
                }
            }
        });

        // ==========================================
        // AJAX Polling — Auto Refresh
        // ==========================================
        const threshold = {{ $threshold }};
        const indicator = document.getElementById('updateIndicator');
        const updateText = document.getElementById('updateText');

        function updateLatest() {
            indicator.classList.add('refreshing');
            updateText.textContent = 'Memperbarui...';

            fetch('/api/sensor/latest')
                .then(r => r.json())
                .then(data => {
                    const suhuEl = document.getElementById('suhu-value');
                    const suhuVal = parseFloat(data.suhu);

                    suhuEl.innerHTML = `${suhuVal.toFixed(1)}<span class="unit">°C</span>`;

                    // Alert blink jika di atas threshold
                    if (suhuVal >= threshold) {
                        suhuEl.classList.add('alert-danger');
                    } else {
                        suhuEl.classList.remove('alert-danger');
                    }

                    document.getElementById('suhu-time').textContent = data.updated_at;
                    document.getElementById('kelembapan-value').innerHTML =
                        `${parseFloat(data.kelembaban).toFixed(1)}<span class="unit">%</span>`;
                    document.getElementById('lokasi-value').textContent = data.lokasi;
                    document.getElementById('waktu-value').textContent = data.waktu;

                    setTimeout(() => {
                        indicator.classList.remove('refreshing');
                        updateText.textContent = 'Diperbarui: ' + data.waktu;
                    }, 500);
                })
                .catch(() => {
                    indicator.classList.remove('refreshing');
                    updateText.textContent = 'Gagal memperbarui';
                });
        }

        function updateChart() {
            fetch('/api/sensor/chart')
                .then(r => r.json())
                .then(data => {
                    sensorChart.data.labels = data.labels;
                    sensorChart.data.datasets[0].data = data.suhu;
                    sensorChart.data.datasets[1].data = data.kelembaban;
                    sensorChart.update('none');
                });
        }

        // Initial load
        updateChart();

        // Polling setiap 5 detik
        setInterval(() => {
            updateLatest();
            updateChart();
        }, 5000);
    </script>
</body>
</html>
