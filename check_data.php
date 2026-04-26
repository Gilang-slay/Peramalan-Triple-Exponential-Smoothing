<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

echo "=== DATABASE CHECK ===\n\n";

$total = Penjualan::count();
echo "Total Penjualan: " . $total . "\n";

$minDate = DB::table('penjualan')->min('tanggal_penjualan');
$maxDate = DB::table('penjualan')->max('tanggal_penjualan');
echo "Min Date: $minDate\n";
echo "Max Date: $maxDate\n";

echo "\nMonthly breakdown:\n";
$monthly = DB::table('penjualan')
    ->selectRaw("DATE_FORMAT(tanggal_penjualan, '%Y-%m') as month, COUNT(*) as cnt")
    ->groupByRaw("DATE_FORMAT(tanggal_penjualan, '%Y-%m')")
    ->orderBy('month')
    ->get();

echo "Total months: " . count($monthly) . "\n";
foreach ($monthly as $m) {
    echo "  {$m->month}: {$m->cnt} transactions\n";
}

echo "\n=== CHECKING SALES VALUE & QUANTITY ===\n";

$salesValue = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", ['2023-01-01', '2025-12-31'])
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.harga_satuan * dp.jumlah) as total")
    ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
    ->orderBy('month')
    ->get();

echo "Sales Value (2023-01 to 2025-12): " . count($salesValue) . " months\n";

$salesQty = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", ['2023-01-01', '2025-12-31'])
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.jumlah) as total")
    ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
    ->orderBy('month')
    ->get();

echo "Sales Quantity (2023-01 to 2025-12): " . count($salesQty) . " months\n";
