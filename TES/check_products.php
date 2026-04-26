<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Produk;
use Illuminate\Support\Facades\DB;

echo "=== SALES DATA PER PRODUK ===\n\n";

$produk = Produk::all();

foreach ($produk as $p) {
    $count = DB::table('detail_penjualan as dp')
        ->join('penjualan as p2', 'dp.id_penjualan', '=', 'p2.id')
        ->where('dp.id_produk', $p->id)
        ->count();

    $months = DB::table('detail_penjualan as dp')
        ->join('penjualan as p2', 'dp.id_penjualan', '=', 'p2.id')
        ->where('dp.id_produk', $p->id)
        ->whereRaw("DATE(p2.tanggal_penjualan) BETWEEN ? AND ?", ['2023-01-01', '2025-12-31'])
        ->selectRaw("DATE_FORMAT(p2.tanggal_penjualan, '%Y-%m') as month")
        ->groupByRaw("DATE_FORMAT(p2.tanggal_penjualan, '%Y-%m')")
        ->count();

    echo "{$p->nama_produk}:\n";
    echo "  Total items sold: $count\n";
    echo "  Months with sales: $months (need min 24)\n";

    if ($months < 24) {
        echo "  ⚠️  NOT ENOUGH DATA FOR FORECAST!\n";
    } else {
        echo "  ✅ OK FOR FORECAST\n";
    }
    echo "\n";
}
