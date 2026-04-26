<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use App\Services\TripleExponentialSmoothingService;
use Illuminate\Support\Facades\DB;

echo "=== TEST FORECAST DENGAN DATA YANG SUDAH DIPERBAIKI ===\n\n";

// Get data untuk Cotton Combed 16s Putih (ID 104)
$data = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->where('dp.id_produk', 104) // Cotton Combed 16s Putih
    ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN '2023-01-01' AND '2025-12-31'")
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.jumlah) as qty")
    ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
    ->orderBy('month')
    ->get();

echo "Data yang digunakan untuk forecast:\n";
echo sprintf("%-15s | %-10s\n", "Bulan", "QTY (PCS)");
echo str_repeat("-", 30) . "\n";

$values = [];
$dates = [];
foreach ($data as $row) {
    echo sprintf("%-15s | %d\n", $row->month, $row->qty);
    $values[] = (float) $row->qty;
    $dates[] = $row->month;
}

echo "\n✓ Total data points: " . count($values) . " bulan\n\n";

// Run forecast dengan parameters default
$alpha = 0.1;
$beta = 0.1;
$gamma = 0.7;
$forecast_periods = 5;

echo "Parameter Forecast:\n";
echo "- Alpha (Level):  $alpha\n";
echo "- Beta (Trend):   $beta\n";
echo "- Gamma (Season): $gamma\n";
echo "- Forecast:       $forecast_periods bulan ke depan\n\n";

try {
    $service = new TripleExponentialSmoothingService($values, $alpha, $beta, $gamma);
    $result = $service->forecast($forecast_periods);

    // Show fitted values untuk verifikasi
    echo "=== FITTED VALUES (2023-2025) ===\n\n";
    echo sprintf("%-15s | %-15s | %-15s\n", "Bulan", "Actual (PCS)", "Forecast (PCS)");
    echo str_repeat("-", 50) . "\n";

    $totalActual = 0;
    $totalFitted = 0;
    $errors = [];

    foreach ($dates as $idx => $date) {
        $actual = $values[$idx];
        $fitted = $result['fitted_values'][$idx];
        $error = abs(($fitted - $actual) / $actual * 100);

        $totalActual += $actual;
        $totalFitted += $fitted;
        $errors[] = $error;

        echo sprintf("%-15s | %-15.0f | %-15.0f\n", $date, $actual, $fitted);
    }

    echo str_repeat("-", 50) . "\n";
    echo sprintf("%-15s | %-15.0f | %-15.0f\n", "TOTAL", $totalActual, $totalFitted);

    $mape = array_sum($errors) / count($errors);
    echo "\n✓ MAPE (Accuracy): " . number_format($mape, 2) . "%\n";

    // Show forecast untuk 5 bulan ke depan (2026)
    echo "\n=== FORECAST 5 BULAN KE DEPAN (2026) ===\n\n";
    echo sprintf("%-15s | %-15s | %-15s | %-15s\n", "Bulan", "Forecast", "Lower Bound", "Upper Bound");
    echo str_repeat("-", 65) . "\n";

    $lastDate = \Carbon\Carbon::createFromFormat('Y-m-d', '2025-12-31')->startOfMonth();

    foreach ($result['forecast'] as $idx => $forecast_item) {
        $forecastDate = $lastDate->copy()->addMonths($forecast_item['period']);
        echo sprintf(
            "%-15s | %-15.0f | %-15.0f | %-15.0f\n",
            $forecastDate->format('Y-m'),
            $forecast_item['forecast'],
            $forecast_item['lower_bound'],
            $forecast_item['upper_bound']
        );
    }

    echo "\n✅ FORECAST BERHASIL!\n";

} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
