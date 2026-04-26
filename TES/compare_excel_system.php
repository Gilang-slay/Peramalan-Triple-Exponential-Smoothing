<?php

// Hasil Excel 2024-2025
$excelForecasts = [
    // 2024
    132,
    137,
    168,
    382,
    175,
    192,
    181,
    344,
    208,
    198,
    335,
    325,
    // 2025
    194,
    185,
    226,
    504,
    232,
    231,
    221,
    409,
    224,
    227,
    368,
    375
];

// Hasil Sistem 2024-2025 
$systemForecasts = [
    // 2024
    144,
    144,
    174,
    389,
    177,
    189,
    177,
    335,
    199,
    190,
    319,
    312,
    // 2025
    186,
    180,
    223,
    493,
    229,
    228,
    221,
    407,
    223,
    226,
    366,
    374
];

// Data actual
$actualData = [
    // 2024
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
    315,
    // 2025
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
    374
];

$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

echo "=== PERBANDINGAN HASIL EXCEL vs SISTEM ===\n";
echo "Parameter: Alpha=0.1, Beta=0.1, Gamma=0.7\n\n";

echo "TAHUN 2024:\n";
echo str_repeat("-", 100) . "\n";
echo "Bulan | Actual | Excel | Sistem | Error Excel% | Error Sistem% | Diff (Excel-Sistem)\n";
echo str_repeat("-", 100) . "\n";

$totalErrorExcel2024 = 0;
$totalErrorSystem2024 = 0;
$totalDiff2024 = 0;

for ($i = 0; $i < 12; $i++) {
    $actual = $actualData[$i];
    $excel = $excelForecasts[$i];
    $system = $systemForecasts[$i];

    $errorExcel = $actual != 0 ? abs(($actual - $excel) / $actual) * 100 : 0;
    $errorSystem = $actual != 0 ? abs(($actual - $system) / $actual) * 100 : 0;
    $diff = $excel - $system;

    $totalErrorExcel2024 += $errorExcel;
    $totalErrorSystem2024 += $errorSystem;
    $totalDiff2024 += abs($diff);

    printf(
        "%-3s  | %6d | %5d | %6d | %12.2f%% | %13.2f%% | %19.0f\n",
        $months[$i],
        $actual,
        $excel,
        $system,
        $errorExcel,
        $errorSystem,
        $diff
    );
}

echo str_repeat("-", 100) . "\n";
printf(
    "AVG 2024: MAPE Excel = %.2f%% | MAPE Sistem = %.2f%% | Avg Diff = %.0f\n\n",
    $totalErrorExcel2024 / 12,
    $totalErrorSystem2024 / 12,
    $totalDiff2024 / 12
);

echo "TAHUN 2025:\n";
echo str_repeat("-", 100) . "\n";
echo "Bulan | Actual | Excel | Sistem | Error Excel% | Error Sistem% | Diff (Excel-Sistem)\n";
echo str_repeat("-", 100) . "\n";

$totalErrorExcel2025 = 0;
$totalErrorSystem2025 = 0;
$totalDiff2025 = 0;

for ($i = 12; $i < 24; $i++) {
    $actual = $actualData[$i];
    $excel = $excelForecasts[$i];
    $system = $systemForecasts[$i];

    $errorExcel = $actual != 0 ? abs(($actual - $excel) / $actual) * 100 : 0;
    $errorSystem = $actual != 0 ? abs(($actual - $system) / $actual) * 100 : 0;
    $diff = $excel - $system;

    $totalErrorExcel2025 += $errorExcel;
    $totalErrorSystem2025 += $errorSystem;
    $totalDiff2025 += abs($diff);

    printf(
        "%-3s  | %6d | %5d | %6d | %12.2f%% | %13.2f%% | %19.0f\n",
        $months[$i - 12],
        $actual,
        $excel,
        $system,
        $errorExcel,
        $errorSystem,
        $diff
    );
}

echo str_repeat("-", 100) . "\n";
printf(
    "AVG 2025: MAPE Excel = %.2f%% | MAPE Sistem = %.2f%% | Avg Diff = %.0f\n\n",
    $totalErrorExcel2025 / 12,
    $totalErrorSystem2025 / 12,
    $totalDiff2025 / 12
);

echo str_repeat("=", 100) . "\n";
echo "KESIMPULAN:\n";
echo str_repeat("=", 100) . "\n";

$avgErrorExcel = ($totalErrorExcel2024 + $totalErrorExcel2025) / 24;
$avgErrorSystem = ($totalErrorSystem2024 + $totalErrorSystem2025) / 24;
$avgTotalDiff = ($totalDiff2024 + $totalDiff2025) / 24;

printf("MAPE Excel:  %.2f%%\n", $avgErrorExcel);
printf("MAPE Sistem: %.2f%%\n", $avgErrorSystem);
printf("Rata-rata perbedaan nilai forecast: %.0f\n\n", $avgTotalDiff);

if ($avgErrorExcel < $avgErrorSystem) {
    echo "→ HASIL EXCEL LEBIH BAIK\n";
} else if ($avgErrorSystem < $avgErrorExcel) {
    echo "→ HASIL SISTEM LEBIH BAIK\n";
} else {
    echo "→ HASIL SAMA AKURAT\n";
}

?>