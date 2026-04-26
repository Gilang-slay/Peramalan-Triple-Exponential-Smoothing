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
echo "\n";

try {
    $service = new \App\Services\TripleExponentialSmoothingService($data, $alpha, $beta, $gamma);

    // Run forecast untuk future periods
    $result = $service->forecast(5);

    // Tampilkan fitted values dalam format list
    echo "FITTED VALUES (FORECAST HASIL PERHITUNGAN):\n";
    echo str_repeat("-", 80) . "\n";

    $fittedList = [];
    foreach ($result['fitted_values'] as $val) {
        $fittedList[] = round($val, 0);
    }

    // Format dalam 12 kolom per tahun
    echo "2023:\n";
    for ($i = 0; $i < 12; $i++) {
        echo $fittedList[$i];
        if ($i < 11)
            echo "\n";
    }

    echo "\n\n2024:\n";
    for ($i = 12; $i < 24; $i++) {
        echo $fittedList[$i];
        if ($i < 23)
            echo "\n";
    }

    echo "\n\n2025:\n";
    for ($i = 24; $i < 36; $i++) {
        echo $fittedList[$i];
        if ($i < 35)
            echo "\n";
    }

    echo "\n\n" . str_repeat("-", 80) . "\n";
    echo "PERBANDINGAN ACTUAL vs FORECAST:\n";
    echo str_repeat("-", 80) . "\n";
    echo "Bulan          | Actual | Forecast | Error% \n";
    echo str_repeat("-", 80) . "\n";

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    foreach ($result['fitted_values'] as $idx => $fitted) {
        $actual = $data[$idx];
        $errorPct = $actual != 0 ? abs(($actual - $fitted) / $actual) * 100 : 0;

        $monthName = $months[$idx % 12];
        $year = 2023 + intval($idx / 12);

        printf(
            "%-3s %4d | %6d | %8.0f | %6.2f%%\n",
            $monthName,
            $year,
            $actual,
            $fitted,
            $errorPct
        );
    }

    echo str_repeat("-", 80) . "\n";
    $mape = $service->getAccuracyMetrics($data, $result['fitted_values'])['mape'];
    echo "OVERALL MAPE: " . round($mape, 2) . "%\n";

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

?>