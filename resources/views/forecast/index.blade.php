@extends('layouts.app')

@section('content')
    <style>
        .forecast-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .forecast-header {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(250, 201, 0, 0.2);
        }

        .forecast-header h1 {
            font-weight: 700;
            margin: 0;
        }

        .form-section {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-section h3 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #FAC900;
        }

        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #FAC900;
            box-shadow: 0 0 0 0.2rem rgba(250, 201, 0, 0.25);
        }

        .parameter-group {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #FAC900;
        }

        .parameter-input {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .parameter-input .form-group {
            flex: 1;
            min-width: 150px;
            margin-bottom: 0;
        }

        .param-description {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 4px;
        }

        .btn-forecast {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            border: none;
            padding: 12px 40px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-forecast:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(250, 201, 0, 0.3);
            color: #2c3e50;
        }

        .btn-forecast:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .result-section {
            display: none;
        }

        .result-section.show {
            display: block;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .metrics-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 15px;
        }

        .metrics-card.mape {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .metrics-card h4 {
            margin: 0 0 5px 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .metrics-card .value {
            font-size: 32px;
            font-weight: 700;
        }

        .metrics-card .unit {
            font-size: 14px;
            opacity: 0.9;
        }

        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 30px;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: #FAC900;
            color: #2c3e50;
            font-weight: 600;
        }

        .table tbody tr {
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .export-btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .export-btn:hover {
            background: #229954;
            transform: translateY(-2px);
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .loading-spinner.show {
            display: block;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #FAC900;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .alert-info {
            background: #e8f4f8;
            border-left: 4px solid #3498db;
            color: #2c3e50;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .tab {
            padding: 12px 20px;
            cursor: pointer;
            border: none;
            background: none;
            font-weight: 600;
            color: #7f8c8d;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab.active {
            color: #FAC900;
            border-bottom-color: #FAC900;
        }

        .tab:hover {
            color: #f5b800;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .import-section {
            background: #f0f7ff;
            border: 2px dashed #3498db;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .import-section:hover {
            background: #e8f4f8;
            border-color: #2980b9;
        }

        .import-section input[type="file"] {
            display: none;
        }

        .param-label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background: #3498db;
            color: white;
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
            cursor: help;
            position: relative;
        }

        .tooltip-box {
            visibility: hidden;
            background-color: #2c3e50;
            color: white;
            text-align: left;
            border-radius: 8px;
            padding: 12px;
            position: absolute;
            z-index: 1000;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            width: 280px;
            font-size: 14px;
            line-height: 1.5;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            white-space: normal;
        }

        .tooltip-box::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #2c3e50 transparent transparent transparent;
        }

        .info-icon:hover .tooltip-box {
            visibility: visible;
        }

        .tooltip-title {
            font-weight: 600;
            margin-bottom: 6px;
            border-bottom: 1px solid rgba(255,255,255,0.3);
            padding-bottom: 6px;
            font-size: 14px;
        }

        .tooltip-content {
            font-size: 13px;
        }
    </style>

    <div class="forecast-container">
        <!-- Header -->
        <div class="forecast-header">
            <h1><i data-lucide="bar-chart-2"></i> Peramalan Penjualan</h1>
            <p style="margin: 5px 0 0 0; opacity: 0.9;">Triple Exponential Smoothing (Holt-Winters)</p>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <h3><i data-lucide="settings"></i> Konfigurasi Peramalan</h3>

            <form id="forecastForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="forecastType">Jenis Peramalan</label>
                            <select id="forecastType" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="total">Total Penjualan Keseluruhan</option>
                                <option value="produk">Per Produk</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6" id="produkWrapper" style="display: none;">
                        <div class="form-group">
                            <label for="produkId">Pilih Produk</label>
                            <select id="produkId" class="form-select">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($produk as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_produk }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="startDate">Tanggal Mulai (Data Historis)</label>
                            <input type="date" id="startDate" class="form-control" value="{{ $earliestDate ?? '' }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="endDate">Tanggal Akhir (Data Historis)</label>
                            <input type="date" id="endDate" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="forecastPeriods">Jumlah Periode Forecast (Bulan)</label>
                    <input type="number" id="forecastPeriods" class="form-control" min="1" max="48"
                        value="1" required>
                </div>

                <!-- Parameters Section -->
                <div class="parameter-group">
                    <h5 style="color: #2c3e50; margin-bottom: 15px; font-weight: 600;">
                        <i data-lucide="trending-up"></i> Parameter Exponential Smoothing
                    </h5>

                    <div class="parameter-input">
                        <div class="form-group">
                            <label for="alpha" class="param-label">
                                Alpha (α) - Level
                                <span class="info-icon">
                                    ?
                                    <div class="tooltip-box">
                                        <div class="tooltip-title">📊 Level (Alpha)</div>
                                        <div class="tooltip-content">
                                            <strong>Fungsi:</strong> Mengontrol tingkat dasar/baseline penjualan<br><br>
                                            <strong>Nilai Tinggi (0.5-1.0):</strong> Model lebih responsif terhadap perubahan data terbaru<br><br>
                                            <strong>Nilai Rendah (0-0.3):</strong> Model lebih stabil, mengabaikan fluktuasi kecil<br><br>
                                            <strong>Default:</strong> 0.2 (keseimbangan stabil-responsif)
                                        </div>
                                    </div>
                                </span>
                            </label>
                            <input type="number" id="alpha" class="form-control" min="0" max="1" step="0.01"
                                value="0.2" required>
                            <div class="param-description">Smoothing level (0-1)</div>
                        </div>

                        <div class="form-group">
                            <label for="beta" class="param-label">
                                Beta (β) - Trend
                                <span class="info-icon">
                                    ?
                                    <div class="tooltip-box">
                                        <div class="tooltip-title">📈 Trend (Beta)</div>
                                        <div class="tooltip-content">
                                            <strong>Fungsi:</strong> Mengontrol arah pergerakan penjualan (naik/turun)<br><br>
                                            <strong>Nilai Tinggi (0.5-1.0):</strong> Model mengikuti tren terbaru dengan sensitif<br><br>
                                            <strong>Nilai Rendah (0-0.3):</strong> Model mengabaikan tren, fokus pada level<br><br>
                                            <strong>Default:</strong> 0.1 (tren minimal)
                                        </div>
                                    </div>
                                </span>
                            </label>
                            <input type="number" id="beta" class="form-control" min="0" max="1" step="0.01"
                                value="0.1" required>
                            <div class="param-description">Smoothing trend (0-1)</div>
                        </div>

                        <div class="form-group">
                            <label for="gamma" class="param-label">
                                Gamma (γ) - Season
                                <span class="info-icon">
                                    ?
                                    <div class="tooltip-box">
                                        <div class="tooltip-title">🔄 Musiman (Gamma)</div>
                                        <div class="tooltip-content">
                                            <strong>Fungsi:</strong> Mengontrol pola musiman/berulang (misal: penjualan tinggi bulan tertentu)<br><br>
                                            <strong>Nilai Tinggi (0.5-1.0):</strong> Model sensitif terhadap pola musiman<br><br>
                                            <strong>Nilai Rendah (0-0.3):</strong> Model mengabaikan pola musiman<br><br>
                                            <strong>Default:</strong> 0.1 (musiman minimal)
                                        </div>
                                    </div>
                                </span>
                            </label>
                            <input type="number" id="gamma" class="form-control" min="0" max="1" step="0.01"
                                value="0.1" required>
                            <div class="param-description">Smoothing seasonal (0-1)</div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px; text-align: center;">
                    <button type="submit" class="btn-forecast">
                        <i data-lucide="rocket"></i> Jalankan Peramalan
                    </button>
                </div>
            </form>
        </div>

        <!-- Loading Spinner -->
        <div class="loading-spinner" id="loadingSpinner">
            <div class="spinner"></div>
            <p>Sedang memproses peramalan...</p>
        </div>

        <!-- Result Section -->
        <div class="result-section" id="resultSection">
            <div id="produkInfoBox" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; display: none;">
                <p style="margin: 0;"><strong><i data-lucide="bar-chart-2"></i> Peramalan untuk:</strong> <span id="produkLabel" style="font-size: 18px; font-weight: 700;"></span></p>
                <p style="margin: 5px 0 0 0; opacity: 0.9; font-size: 14px;">Tanggal & Jam: <span id="forecastTimeLabel" style="font-weight: 600;"></span></p>
            </div>

            <div class="alert-info">
                <strong><i data-lucide="info"></i> Informasi:</strong> Hasil peramalan di bawah ini berdasarkan parameter yang Anda masukkan.
                Akurasi peramalan dapat dilihat dari metrik MAPE (Mean Absolute Percentage Error).
            </div>

            <!-- Metrics Row: PCS Only -->
            <div class="row" id="metricsRow" style="margin-bottom: 30px;">
                <div class="col-md-6">
                    <div class="metrics-card" style="background: linear-gradient(135deg, #ffa502 0%, #ffb81c 100%);">
                        <h4>MAPE</h4>
                        <div class="value" id="mapeValuePcs">0</div>
                        <div class="unit">%</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="form-section">
                <div class="tabs">
                    <button class="tab active" data-tab="chart-quantity-tab">
                        <i data-lucide="package"></i> Chart Peramalan
                    </button>
                    <button class="tab" data-tab="fitted-forecast-tab">
                        <i data-lucide="trending-up"></i> Peramalan Terpasang (2024-2025)
                    </button>
                    <button class="tab" data-tab="forecast-tab">
                        <i data-lucide="wand-2"></i> Peramalan Masa Depan (2026+)
                    </button>
                    <button class="tab" data-tab="seasonal-tab">
                        <i data-lucide="refresh-cw"></i> Indeks Musiman
                    </button>
                </div>

                <!-- Chart Quantity Tab -->
                <div id="chart-quantity-tab" class="tab-content active">
                    <div class="chart-container">
                        <canvas id="forecastChartQuantity"></canvas>
                    </div>
                </div>

                <!-- Fitted Forecast Tab (2024-2025) -->
                <div id="fitted-forecast-tab" class="tab-content">
                    <p style="background: #e8f4f8; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
                        <strong><i data-lucide="edit"></i> Peramalan Terpasang:</strong> Menunjukkan hasil peramalan model untuk periode historis (2024-2025).
                        Bandingkan forecast dengan actual untuk melihat akurasi model.
                    </p>

                    <!-- Fitted Chart -->
                    <div style="margin-bottom: 30px;">
                        <h4 style="margin-bottom: 10px;"><i data-lucide="package"></i> Chart Peramalan Terpasang PCS</h4>
                        <div class="chart-container">
                            <canvas id="fittedChartQuantity"></canvas>
                        </div>
                    </div>

                    <!-- Fitted Table -->
                    <h4 style="margin-bottom: 10px; margin-top: 20px;"><i data-lucide="bar-chart-2"></i> Tabel Detail Peramalan Terpasang</h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Tanggal Peramalan</th>
                                    <th>Produk</th>
                                    <th colspan="3" style="text-align: center;"><i data-lucide="gift"></i> Jumlah (PCS)</th>
                                    <th style="text-align: center;"><i data-lucide="gauge"></i> Akurasi</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th>Aktual</th>
                                    <th>Forecast</th>
                                    <th>% Error</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="fittedForecastTableBody">
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Future Forecast Table (2026+) -->
                <div id="forecast-tab" class="tab-content">
                    <p style="background: #fff4e6; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
                        <strong><i data-lucide="wand-2"></i> Peramalan Masa Depan:</strong> Peramalan untuk periode mendatang.
                    </p>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Tanggal Peramalan</th>
                                    <th>Produk</th>
                                    <th style="text-align: center;"><i data-lucide="gift"></i> Forecast (PCS)</th>
                                </tr>
                            </thead>
                            <tbody id="forecastTableBody">
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                        @if(auth()->user()->role !== 'manager')
                        <a href="{{ route('forecast.laporan') }}" class="export-btn" style="background: #667eea; text-decoration: none; display: inline-flex; align-items: center;">
                            <i data-lucide="bar-chart-2"></i> Lihat Laporan Peramalan
                        </a>
                        @endif
                        <button class="export-btn" id="exportBtn">
                            <i data-lucide="save"></i> Export ke CSV
                        </button>
                    </div>
                </div>

                <!-- Seasonal Indices Tab -->
                <div id="seasonal-tab" class="tab-content">
                    <div class="chart-container">
                        <canvas id="seasonalChart"></canvas>
                    </div>
                    <p style="color: #7f8c8d; font-size: 14px; margin-top: 15px;">
                        Indeks musiman menunjukkan pola berulang dalam data. Nilai > 1 menunjukkan periode dengan
                        penjualan tinggi, nilai < 1 menunjukkan periode dengan penjualan rendah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        let forecastChartQuantityInstance = null;
        let fittedChartQuantityInstance = null;
        let seasonalChartInstance = null;
        let currentForecastData = null;

        // Storage utilities
        const STORAGE_KEY = 'forecast_data_cache';
        const TIMESTAMP_KEY = 'forecast_timestamp';

        function saveForecastToStorage(data) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
                localStorage.setItem(TIMESTAMP_KEY, new Date().toISOString());
            } catch(e) {
                console.warn('Failed to save to localStorage:', e);
            }
        }

        function loadForecastFromStorage() {
            try {
                const data = localStorage.getItem(STORAGE_KEY);
                return data ? JSON.parse(data) : null;
            } catch(e) {
                console.warn('Failed to load from localStorage:', e);
                return null;
            }
        }

        function getCachedTimestamp() {
            try {
                const timestamp = localStorage.getItem(TIMESTAMP_KEY);
                return timestamp ? new Date(timestamp).toLocaleString('id-ID') : null;
            } catch(e) {
                return null;
            }
        }

        function clearForecastCache() {
            try {
                localStorage.removeItem(STORAGE_KEY);
                localStorage.removeItem(TIMESTAMP_KEY);
            } catch(e) {
                console.warn('Failed to clear localStorage:', e);
            }
        }

        // Load cached data on page load
        document.addEventListener('DOMContentLoaded', function() {
            const cachedData = loadForecastFromStorage();
            if (cachedData) {
                currentForecastData = cachedData;
                displayResults(cachedData);
                
                const timestamp = getCachedTimestamp();
                const cacheNotification = document.createElement('div');
                cacheNotification.className = 'alert-info';
                cacheNotification.innerHTML = `
                    <strong><i data-lucide="check-circle"></i> Cache Loaded:</strong> Data peramalan sebelumnya berhasil dimuat
                    (${timestamp}).
                    <button onclick="clearForecastCache(); location.reload();" style="margin-left: 10px; padding: 5px 10px; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Bersihkan Cache
                    </button>
                `;
                const resultSection = document.getElementById('resultSection');
                if (resultSection) {
                    resultSection.parentNode.insertBefore(cacheNotification, resultSection);
                }

                // Re-initialize Lucide icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        });

        document.getElementById('forecastType').addEventListener('change', function() {
            const produkWrapper = document.getElementById('produkWrapper');
            if (this.value === 'produk') {
                produkWrapper.style.display = 'block';
                document.getElementById('produkId').required = true;
            } else {
                produkWrapper.style.display = 'none';
                document.getElementById('produkId').required = false;
            }
        });

        document.getElementById('forecastForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const forecastType = document.getElementById('forecastType').value;
            if (!forecastType) {
                Swal.fire({
                    title: 'Pilih Jenis Peramalan',
                    text: 'Silakan pilih jenis peramalan terlebih dahulu',
                    icon: 'warning',
                    confirmButtonColor: '#e74c3c'
                });
                return;
            }
            if (forecastType === 'produk' && !document.getElementById('produkId').value) {
                Swal.fire({
                    title: 'Pilih Produk',
                    text: 'Silakan pilih produk terlebih dahulu',
                    icon: 'warning',
                    confirmButtonColor: '#e74c3c'
                });
                return;
            }

            document.getElementById('loadingSpinner').classList.add('show');
            document.getElementById('resultSection').classList.remove('show');

            try {
                const response = await fetch('{{ route('forecast.run') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    credentials: 'include', // Include cookies for session
                    body: JSON.stringify({
                        forecast_type: forecastType,
                        produk_id: document.getElementById('produkId').value || null,
                        forecast_periods: parseInt(document.getElementById('forecastPeriods').value),
                        start_date: document.getElementById('startDate').value,
                        end_date: document.getElementById('endDate').value,
                        alpha: parseFloat(document.getElementById('alpha').value),
                        beta: parseFloat(document.getElementById('beta').value),
                        gamma: parseFloat(document.getElementById('gamma').value),
                    })
                });

                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Forecast gagal');
                currentForecastData = data;
                saveForecastToStorage(data); // Save to localStorage
                displayResults(data);
                
                // Notify user with Sweet Alert
                Swal.fire({
                    title: 'Peramalan Berhasil!',
                    text: 'Data peramalan telah disimpan. Klik menu "Laporan Peramalan" untuk melihat hasilnya.',
                    icon: 'success',
                    confirmButtonColor: '#27ae60',
                    confirmButtonText: 'OK'
                });
            } catch (error) {
                Swal.fire({
                    title: 'Peramalan Gagal',
                    text: 'Error: ' + error.message,
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
            } finally {
                document.getElementById('loadingSpinner').classList.remove('show');
            }
        });

        function displayResults(data) {
            // Display produk info
            const produkInfoBox = document.getElementById('produkInfoBox');
            const produkLabel = document.getElementById('produkLabel');
            const forecastTimeLabel = document.getElementById('forecastTimeLabel');

            if (data.produk_nama) {
                produkLabel.textContent = data.produk_nama;
            } else {
                produkLabel.textContent = 'Total Penjualan Keseluruhan';
            }
            
            if (data.timestamp) {
                forecastTimeLabel.textContent = formatTimestampToIndonesian(data.timestamp);
            }
            
            produkInfoBox.style.display = 'block';

            document.getElementById('mapeValuePcs').textContent = data.metrics_quantity.mape.toFixed(2);

            // Display fitted forecast (historical period)
            // Note: Data 2023 sudah di-filter di backend (periode inisialisasi TES)
            const fittedTableBody = document.getElementById('fittedForecastTableBody');
            if (fittedTableBody && data.fitted_forecast) {
                fittedTableBody.innerHTML = '';
                let forecastTimestamp = data.timestamp ? formatTimestampToIndonesian(data.timestamp) : 'N/A';
                let produkNama = data.produk_nama || 'Total Penjualan Keseluruhan';

                data.fitted_forecast.forEach((item) => {
                    const actualQty = item.actual_quantity || 0;
                    const forecastQty = item.forecast_quantity || 0;

                    // Calculate percentage error: |actual - forecast| / actual * 100
                    const percentageError = actualQty > 0
                        ? Math.abs(actualQty - forecastQty) / actualQty * 100
                        : 0;

                    // Determine accuracy category and color
                    let accuracyLabel = '';
                    let accuracyColor = '';
                    let backgroundColor = '';

                    if (percentageError <= 10) {
                        accuracyLabel = 'Sangat Baik';
                        accuracyColor = '#27ae60'; // green
                        backgroundColor = '#d5f4e6';
                    } else if (percentageError <= 20) {
                        accuracyLabel = 'Baik';
                        accuracyColor = '#3498db'; // blue
                        backgroundColor = '#d6eaf8';
                    } else if (percentageError <= 50) {
                        accuracyLabel = 'Wajar';
                        accuracyColor = '#f39c12'; // orange
                        backgroundColor = '#fef5e7';
                    } else {
                        accuracyLabel = 'Rendah';
                        accuracyColor = '#e74c3c'; // red
                        backgroundColor = '#fadbd8';
                    }

                    // Color for % error
                    let errorStyle = 'color: #27ae60;'; // green
                    if (percentageError > 20) errorStyle = 'color: #e74c3c;'; // red
                    else if (percentageError > 10) errorStyle = 'color: #f39c12;'; // orange

                    let periodName = formatMonthYear(item.date);
                    const row = `<tr>
                        <td><strong>${periodName}</strong></td>
                        <td>${forecastTimestamp}</td>
                        <td><strong>${produkNama}</strong></td>
                        <td style="text-align: right;">${Math.round(actualQty)} PCS</td>
                        <td style="text-align: right;">${Math.round(forecastQty)} PCS</td>
                        <td style="text-align: right; ${errorStyle}"><strong>${percentageError.toFixed(2)}%</strong></td>
                        <td style="text-align: center;">
                            <span style="display: inline-block; padding: 6px 12px; border-radius: 20px; background-color: ${backgroundColor}; color: ${accuracyColor}; font-weight: bold; font-size: 13px;">
                                ${accuracyLabel}
                            </span>
                        </td>
                    </tr>`;
                    fittedTableBody.innerHTML += row;
                });
            }

            // Display future forecast
            const tableBody = document.getElementById('forecastTableBody');
            tableBody.innerHTML = '';
            let forecastTimestamp = data.timestamp ? formatTimestampToIndonesian(data.timestamp) : 'N/A';
            let produkNama = data.produk_nama || 'Total Penjualan Keseluruhan';
            data.forecast.forEach((item) => {
                let periodName = formatMonthYear(item.date);
                const row = `<tr><td><strong>${periodName}</strong></td><td>${forecastTimestamp}</td><td><strong>${produkNama}</strong></td><td style="text-align: right;"><strong>${Math.round(item.forecast_quantity)} PCS</strong></td></tr>`;
                tableBody.innerHTML += row;
            });

            drawForecastChartQuantity(data);
            drawFittedChartQuantity(data);
            drawSeasonalChart(data);
            document.getElementById('resultSection').classList.add('show');

            // Re-initialize Lucide icons for dynamically added content
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }

        function drawForecastChartQuantity(data) {
            const ctx = document.getElementById('forecastChartQuantity').getContext('2d');
            const allDates = [...data.historical_data_quantity.dates];
            const allValues = [...data.historical_data_quantity.values];
            const forecastValues = new Array(data.historical_data_quantity.values.length).fill(null);

            data.forecast.forEach((f, i) => {
                if (i < 12) {
                    allDates.push(f.date);
                    allValues.push(null);
                    forecastValues.push(f.forecast_quantity);
                }
            });

            if (forecastChartQuantityInstance) forecastChartQuantityInstance.destroy();
            forecastChartQuantityInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: allDates,
                    datasets: [{label: 'Data Historis (PCS)', data: allValues, borderColor: '#27ae60', backgroundColor: 'rgba(39, 174, 96, 0.1)', borderWidth: 2, tension: 0.4, fill: false, pointRadius: 4}, {label: 'Forecast (PCS)', data: forecastValues, borderColor: '#e74c3c', backgroundColor: 'rgba(231, 76, 60, 0.1)', borderWidth: 2, borderDash: [5, 5], tension: 0.4, fill: false, pointRadius: 4}]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true, ticks: { callback: function(v) { return Math.round(v) + ' PCS'; } } } } }
            });
        }

        function drawFittedChartQuantity(data) {
            if (!data.fitted_forecast || data.fitted_forecast.length === 0) return;

            const ctx = document.getElementById('fittedChartQuantity').getContext('2d');
            // Note: Data 2023 sudah di-filter di backend (periode inisialisasi TES)
            const dates = data.fitted_forecast.map(f => f.date);
            const actualQuantity = data.fitted_forecast.map(f => f.actual_quantity);
            const forecastQuantity = data.fitted_forecast.map(f => f.forecast_quantity);

            if (fittedChartQuantityInstance) fittedChartQuantityInstance.destroy();
            fittedChartQuantityInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [
                        {label: 'Actual Quantity (PCS)', data: actualQuantity, borderColor: '#3498db', backgroundColor: 'rgba(52, 152, 219, 0.1)', borderWidth: 2, tension: 0.4, fill: false, pointRadius: 4},
                        {label: 'Fitted Forecast (PCS)', data: forecastQuantity, borderColor: '#e74c3c', backgroundColor: 'rgba(231, 76, 60, 0.1)', borderWidth: 2, tension: 0.4, fill: false, pointRadius: 4}
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true, ticks: { callback: function(v) { return Math.round(v) + ' PCS'; } } } }
                }
            });
        }

        function drawSeasonalChart(data) {
            const ctx = document.getElementById('seasonalChart').getContext('2d');
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const indices = data.seasonal_indices.slice(0, 12);

            if (seasonalChartInstance) seasonalChartInstance.destroy();
            seasonalChartInstance = new Chart(ctx, {
                type: 'bar',
                data: { labels: months, datasets: [{label: 'Indeks Musiman', data: indices, backgroundColor: indices.map(v => v > 1 ? '#27ae60' : '#e74c3c'), borderColor: '#2c3e50', borderWidth: 1}] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
            });
        }

        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const tabName = this.getAttribute('data-tab');
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                document.getElementById(tabName).classList.add('active');
                setTimeout(() => {
                    if (tabName === 'chart-value-tab' && forecastChartValueInstance) forecastChartValueInstance.resize();
                    else if (tabName === 'chart-quantity-tab' && forecastChartQuantityInstance) forecastChartQuantityInstance.resize();
                    else if (tabName === 'fitted-forecast-tab') {
                        if (fittedChartValueInstance) fittedChartValueInstance.resize();
                        if (fittedChartQuantityInstance) fittedChartQuantityInstance.resize();
                    }
                    else if (tabName === 'seasonal-tab' && seasonalChartInstance) seasonalChartInstance.resize();
                }, 100);
            });
        });

        document.getElementById('exportBtn').addEventListener('click', function() {
            if (!currentForecastData) return;
            const csv = generateCSV(currentForecastData);
            downloadCSV(csv, 'forecast_' + new Date().toISOString().split('T')[0] + '.csv');
        });

        function generateCSV(data) {
            let csv = 'Forecast Penjualan - ' + data.forecast_label + '\n\n';
            csv += 'FORECAST DALAM RUPIAH (Rp)\n';
            csv += 'Periode,Tanggal,Forecast\n';
            data.forecast.forEach(item => {
                csv += `${item.period},${item.date},${item.forecast_value}\n`;
            });
            csv += '\n\nFORECAST DALAM JUMLAH (PCS)\n';
            csv += 'Periode,Tanggal,Forecast\n';
            data.forecast.forEach(item => {
                csv += `${item.period},${item.date},${item.forecast_quantity}\n`;
            });
            return csv;
        }

        function downloadCSV(csv, filename) {
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            a.click();
            window.URL.revokeObjectURL(url);
        }

        function formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
        }

        function formatMonthYear(dateStr) {
            // Convert "2026-01" to "Januari 2026"
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                          'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const parts = dateStr.split('-');
            const year = parts[0];
            const month = parseInt(parts[1]) - 1;
            return months[month] + ' ' + year;
        }

        function formatTimestampToIndonesian(timestamp) {
            // Convert "2026-02-21 14:30:45" to "21-02-2026 14:30:45"
            const [date, time] = timestamp.split(' ');
            const [year, month, day] = date.split('-');
            return day + '-' + month + '-' + year + ' ' + time;
        }
    </script>
@endsection
