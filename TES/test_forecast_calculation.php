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
$forecastPeriods = 5; // Forecast 5 bulan ke depan

echo "=== TRIPLE EXPONENTIAL SMOOTHING TEST ===\n";
echo "Data: " . count($data) . " bulan (Jan 2023 - Des 2025)\n";
echo "Alpha: $alpha, Beta: $beta, Gamma: $gamma\n";
echo "Forecast Periods: $forecastPeriods\n";
echo "\n";

try {
    $service = new \App\Services\TripleExponentialSmoothingService($data, $alpha, $beta, $gamma);
    $result = $service->forecast($forecastPeriods);

    // Hitung initialization values
    $L = array_sum(array_slice($data, 0, 12)) / 12;
    $sum = 0;
    for ($i = 0; $i < 12; $i++) {
        $sum += $data[$i + 12] - $data[$i];
    }
    $T = $sum / 144; // (1/12²)

    echo "=== INITIALIZATION VALUES ===\n";
    echo "L₀ (Level awal): " . round($L, 4) . "\n";
    echo "T₀ (Trend awal): " . round($T, 4) . "\n";
    echo "S₀ (Seasonal indices):\n";
    for ($i = 0; $i < 12; $i++) {
        $S = $L > 0 ? $data[$i] / $L : 1;
        $month = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
        echo "  S[$month]: " . round($S, 4) . "\n";
    }

    echo "\n=== FITTED VALUES (Historical Forecast) ===\n";
    echo "Bulan,Actual,Fitted,Error,Error%\n";
    $totalError = 0;
    $totalErrorPct = 0;
    foreach ($result['fitted_values'] as $idx => $fitted) {
        $actual = $data[$idx];
        $error = $actual - $fitted;
        $errorPct = $actual != 0 ? ($error / $actual) * 100 : 0;
        $totalError += abs($error);
        $totalErrorPct += abs($errorPct);

        $month = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
        $year = 2023 + intval($idx / 12);
        $monthNum = ($idx % 12) + 1;

        echo "$year-$monthNum,$actual," . round($fitted, 2) . "," . round($error, 2) . "," . round($errorPct, 2) . "%\n";
    }

    echo "\n=== METRICS ===\n";
    $mae = $totalError / count($result['fitted_values']);
    $mape = $totalErrorPct / count($result['fitted_values']);
    echo "MAE (Mean Absolute Error): " . round($mae, 2) . "\n";
    echo "MAPE (Mean Absolute Percentage Error): " . round($mape, 2) . "%\n";

    echo "\n=== FORECAST (5 Bulan Ke Depan) ===\n";
    echo "Periode,Forecast\n";
    foreach ($result['forecast'] as $f) {
        $periodMonth = $f['period'];
        $forecastValue = round($f['forecast'], 0);
        echo "Bulan+$periodMonth,$forecastValue PCS\n";
    }

    echo "\n=== DETAIL FORECAST ===\n";
    foreach ($result['forecast'] as $f) {
        echo "Periode: Bulan +" . $f['period'] . "\n";
        echo "  Forecast: " . round($f['forecast'], 2) . " PCS\n";
        echo "  Lower Bound (95%): " . round($f['lower_bound'], 2) . " PCS\n";
        echo "  Upper Bound (95%): " . round($f['upper_bound'], 2) . " PCS\n";
    }

    echo "\n=== FINAL STATE ===\n";
    echo "Final Level (L): " . round($result['final_level'], 4) . "\n";
    echo "Final Trend (T): " . round($result['final_trend'], 4) . "\n";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

?>