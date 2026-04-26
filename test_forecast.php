<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Services\TripleExponentialSmoothingService;

echo "=== TESTING TOTAL FORECAST ===\n\n";

// Query total sales
$sales = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", ['2023-01-01', '2025-12-31'])
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.harga_satuan * dp.jumlah) as total")
    ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
    ->orderBy('month')
    ->get();

echo "Query returned: " . count($sales) . " months\n\n";

$values = [];
foreach ($sales as $sale) {
    $values[] = (float) $sale->total;
}

echo "Data values:\n";
print_r($values);

echo "\nTrying to run forecast...\n";

try {
    $service = new TripleExponentialSmoothingService($values, 0.2, 0.1, 0.1);
    $result = $service->forecast(12);
    echo "✅ Forecast succeeded!\n";
    echo "Forecast for 12 months:\n";
    foreach ($result['forecast'] as $f) {
        echo "  Period {$f['period']}: " . number_format($f['forecast'], 0) . "\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
