<?php

require 'app/Services/TripleExponentialSmoothingService.php';

// Data dari Januari 2023 - Desember 2025 (36 bulan)
$data = [
    129,
    129,
    154,
    340,
    151,
    160,
    147,
    273,
    161,
    152,
    253,
    244,  // 2023
    155,
    148,
    185,
    416,
    199,
    194,
    191,
    351,
    184,
    191,
    302,
    315,  // 2024
    177,
    176,
    235,
    469,
    224,
    227,
    233,
    414,
    229,
    227,
    364,
    374   // 2025
];

$alpha = 0.1;
$beta = 0.1;
$gamma = 0.7;

echo "=== FORECAST DATA HISTORIS (JAN 2023 - DES 2025) ===\n";
echo "Parameter: Alpha=$alpha, Beta=$beta, Gamma=$gamma\n";
echo str_repeat("=", 80) . "\n\n";

try {
    $service = new \App\Services\TripleExponentialSmoothingService($data, $alpha, $beta, $gamma);

    // Run forecast untuk future periods (kita ambil 5 untuk melihat next forecast juga)
    $result = $service->forecast(5);

    // Tampilkan fitted values (forecast untuk periode historis)
    echo "FITTED VALUES (FORECAST UNTUK DATA HISTORIS):\n";
    echo str_repeat("-", 80) . "\n";
    echo "Bulan          | Actual | Forecast | Error  | Error%  | Akurat?\n";
    echo str_repeat("-", 80) . "\n";

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $totalAbsError = 0;
    $errorCount = 0;

    foreach ($result['fitted_values'] as $idx => $fitted) {
        $actual = $data[$idx];
        $error = $actual - $fitted;
        $errorPct = $actual != 0 ? abs(($actual - $fitted) / $actual) * 100 : 0;
        $totalAbsError += abs($error);
        $errorCount++;

        $monthName = $months[$idx % 12];
        $year = 2023 + intval($idx / 12);
        $accurate = $errorPct <= 10 ? "✓ BAIK" : ($errorPct <= 15 ? "⚠ SEDANG" : "✗ KURANG");

        printf(
            "%-3s %4d | %6d | %8.2f | %6.2f | %6.2f%% | %s\n",
            $monthName,
            $year,
            $actual,
            $fitted,
            $error,
            $errorPct,
            $accurate
        );
    }

    echo str_repeat("-", 80) . "\n";
    $mae = $totalAbsError / $errorCount;
    echo "MAE (Mean Absolute Error): " . round($mae, 2) . " PCS\n";

    $mape = $service->getAccuracyMetrics($data, $result['fitted_values'])['mape'];
    echo "MAPE (Mean Absolute Percentage Error): " . round($mape, 2) . "%\n";

    echo "\n" . str_repeat("=", 80) . "\n";
    echo "FORECAST 5 BULAN KE DEPAN (JAN 2026 - MEI 2026):\n";
    echo str_repeat("-", 80) . "\n";
    echo "Bulan     | Forecast | Lower Bound | Upper Bound\n";
    echo str_repeat("-", 80) . "\n";

    foreach ($result['forecast'] as $f) {
        $monthNum = $f['period'] + 11; // Period 1 = Jan 2026 (bulan ke-37 dari Jan 2023)
        $forecastMonth = $months[($monthNum - 1) % 12];
        printf(
            "%-3s 2026 | %8.0f | %11.0f | %11.0f\n",
            $forecastMonth,
            $f['forecast'],
            $f['lower_bound'],
            $f['upper_bound']
        );
    }

    echo str_repeat("=", 80) . "\n";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

?>