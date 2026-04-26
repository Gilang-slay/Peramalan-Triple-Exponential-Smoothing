<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== YANG BENAR: HANYA COTTON COMBED 16S PUTIH ===\n\n";

// Correct query - hanya Putih saja
$putihOnly = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', '=', 'Cotton Combed 16s Putih')  // <-- EXACT NAME
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-%d') as tanggal, SUM(dp.jumlah) as qty")
    ->groupBy(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-%d')"))
    ->orderBy('tanggal')
    ->get();

echo sprintf("%-12s | %-10s\n", "Tanggal", "QTY (PCS)");
echo str_repeat("-", 25) . "\n";

$totalJanuary = 0;
foreach ($putihOnly as $row) {
    echo sprintf("%-12s | %d\n", $row->tanggal, $row->qty);
    $totalJanuary += $row->qty;
}
echo str_repeat("-", 25) . "\n";
echo "TOTAL JANUARY 2023 (PUTIH SAJA): " . $totalJanuary . " PCS\n";

echo "\n=== SEMUA WARNA DIGABUNG (YANG SEKARANG SISTEM LAKUKAN) ===\n\n";

// All colors combined
$allColors = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', 'like', '%Cotton Combed 16s%')  // <-- ALL COLORS
    ->selectRaw("pr.nama_produk, SUM(dp.jumlah) as qty")
    ->groupBy('pr.nama_produk')
    ->orderBy('pr.nama_produk')
    ->get();

echo sprintf("%-25s | %-10s\n", "Produk", "QTY (PCS)");
echo str_repeat("-", 40) . "\n";

$grandTotal = 0;
foreach ($allColors as $row) {
    echo sprintf("%-25s | %d\n", $row->nama_produk, $row->qty);
    $grandTotal += $row->qty;
}
echo str_repeat("-", 40) . "\n";
echo "TOTAL SEMUA WARNA: " . $grandTotal . " PCS\n";

echo "\n✓ KESIMPULAN:\n";
echo "- Excel: Cotton Combed 16s Putih January 2023 = 129 PCS\n";
echo "- Database (PUTIH SAJA): = " . $totalJanuary . " PCS\n";
echo "- Database (SEMUA WARNA): = " . $grandTotal . " PCS\n";
