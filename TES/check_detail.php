<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Produk;
use Illuminate\Support\Facades\DB;

echo "=== DETAILED CHECK ===\n\n";

$p = Produk::first();
echo "Testing with: {$p->nama_produk}\n\n";

$sales = DB::table('detail_penjualan as dp')
    ->join('penjualan as p2', 'dp.id_penjualan', '=', 'p2.id')
    ->where('dp.id_produk', $p->id)
    ->whereRaw("DATE(p2.tanggal_penjualan) BETWEEN ? AND ?", ['2023-01-01', '2025-12-31'])
    ->selectRaw("DATE_FORMAT(p2.tanggal_penjualan, '%Y-%m') as month, COUNT(*) as cnt, SUM(dp.jumlah) as qty")
    ->groupByRaw("DATE_FORMAT(p2.tanggal_penjualan, '%Y-%m')")
    ->orderBy('month')
    ->get();

echo "Result count: " . count($sales) . "\n";
echo "Expected: 36 months\n\n";

echo "Months with data:\n";
foreach ($sales as $s) {
    echo "{$s->month}: {$s->cnt} transactions, {$s->qty} units\n";
}
