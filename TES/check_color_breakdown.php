<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== CHECK SEMUA PRODUK COTTON COMBED 16S ===\n\n";

// Lihat semua produk cotton combed 16s
$products = DB::table('produk')
    ->where('nama_produk', 'like', '%cotton%combed%16%')
    ->get();

echo "Produk yang tersedia:\n";
foreach ($products as $p) {
    echo sprintf("ID: %d | Nama: %s | Warna: %s\n", $p->id, $p->nama_produk, $p->warna);
}

echo "\n=== DATA PER WARNA - JANUARY 2023 ===\n\n";

// Breakdown January 2023 by color
$january2023 = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', 'like', '%cotton%combed%16%')
    ->selectRaw("pr.id, pr.nama_produk, pr.warna, SUM(dp.jumlah) as qty")
    ->groupBy('pr.id', 'pr.nama_produk', 'pr.warna')
    ->get();

$total = 0;
foreach ($january2023 as $row) {
    echo sprintf("Produk: %s | Warna: %-10s | QTY: %d PCS\n", $row->nama_produk, $row->warna, $row->qty);
    $total += $row->qty;
}
echo "\nTOTAL: " . $total . " PCS\n";

// Check khusus Putih
$putih = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', 'like', '%cotton%combed%16%')
    ->where('pr.warna', 'like', '%putih%')
    ->sum('dp.jumlah');

echo "\n✓ Cotton Combed 16s PUTIH (JANUARY 2023): " . $putih . " PCS\n";

// Check all colors for Cotton Combed 16s Putih full year 2023
echo "\n=== DATA PER BULAN - COTTON COMBED 16S PUTIH 2023 ===\n\n";
echo sprintf("%-15s | %-10s\n", "Bulan", "Qty (PCS)");
echo str_repeat("-", 30) . "\n";

$fullYear = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y') = '2023'")
    ->where('pr.nama_produk', 'like', '%cotton%combed%16%')
    ->where('pr.warna', 'like', '%putih%')
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') as bulan, SUM(dp.jumlah) as qty")
    ->groupBy('bulan')
    ->orderBy('bulan')
    ->get();

foreach ($fullYear as $row) {
    echo sprintf("%-15s | %d\n", $row->bulan, $row->qty);
}
