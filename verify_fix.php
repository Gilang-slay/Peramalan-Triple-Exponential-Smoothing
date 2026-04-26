<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== VERIFIKASI DATA SETELAH FIX ===\n\n";

// Check Cotton Combed 16s per warna - January 2023
$result = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', 'like', '%Cotton Combed 16s%')
    ->selectRaw("pr.nama_produk, SUM(dp.jumlah) as qty")
    ->groupBy('pr.nama_produk')
    ->orderBy('pr.nama_produk')
    ->get();

echo sprintf("%-30s | %-10s | %s\n", "Produk", "QTY (PCS)", "Status");
echo str_repeat("-", 55) . "\n";

$expected = [
    'Cotton Combed 16s Putih' => 129,
    'Cotton Combed 16s Hitam' => 128,
    'Cotton Combed 16s Biru Tosca' => 80,
    'Cotton Combed 16s Merah' => 68,
    'Cotton Combed 16s Kream' => 78,
];

foreach ($result as $row) {
    $exp = $expected[$row->nama_produk] ?? null;
    $status = ($exp && $row->qty == $exp) ? "✅ BENAR" : "❌ SALAH";
    echo sprintf("%-30s | %-10d | %s\n", $row->nama_produk, $row->qty, $status);
}

echo str_repeat("-", 55) . "\n";
$total = $result->sum('qty');
echo sprintf("%-30s | %-10d\n", "TOTAL", $total);

echo "\n=== FULL 2023 - COTTON COMBED 16S PUTIH ===\n\n";

$fullYear = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y') = '2023'")
    ->where('pr.nama_produk', '=', 'Cotton Combed 16s Putih')
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') as bulan, SUM(dp.jumlah) as qty")
    ->groupBy('bulan')
    ->orderBy('bulan')
    ->get();

foreach ($fullYear as $row) {
    echo sprintf("%s: %d PCS\n", $row->bulan, $row->qty);
}
