<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== DEBUG: APA SAJA DATA DI DATABASE JANUARY 2023? ===\n\n";

// Check ALL data di penjualan untuk January 2023
$allData = DB::table('penjualan as p')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->selectRaw("DATE(p.tanggal_penjualan) as tanggal, COUNT(*) as jumlah_penjualan")
    ->groupBy(DB::raw("DATE(p.tanggal_penjualan)"))
    ->orderBy('tanggal')
    ->get();

echo "Jumlah penjualan di January 2023: " . count($allData) . " hari\n";
$totalTransaksi = 0;
foreach ($allData as $row) {
    $totalTransaksi += $row->jumlah_penjualan;
}
echo "Total transaksi: " . $totalTransaksi . "\n\n";

// Check detail_penjualan
$detailCount = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->count();

echo "Total detail_penjualan entries di January 2023: " . $detailCount . "\n\n";

// Check what products exist
$products = DB::table('produk')
    ->where('nama_produk', 'like', '%cotton%')
    ->get();

echo "=== SEMUA PRODUK COTTON ===\n";
foreach ($products as $p) {
    echo sprintf("ID: %3d | Nama: %-20s | Warna: %s\n", $p->id, $p->nama_produk, $p->warna);
}

echo "\n=== DATA PER PRODUK JANUARY 2023 ===\n\n";

// Check per product
$perProduk = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', 'like', '%cotton%combed%')
    ->selectRaw("pr.id, pr.nama_produk, pr.warna, SUM(dp.jumlah) as qty")
    ->groupBy('pr.id', 'pr.nama_produk', 'pr.warna')
    ->orderBy('pr.nama_produk', 'pr.warna')
    ->get();

echo sprintf("%-5s | %-25s | %-15s | %-10s\n", "ID", "Nama", "Warna", "QTY");
echo str_repeat("-", 60) . "\n";

$total = 0;
foreach ($perProduk as $row) {
    echo sprintf("%-5d | %-25s | %-15s | %d\n", $row->id, $row->nama_produk, $row->warna, $row->qty);
    $total += $row->qty;
}
echo str_repeat("-", 60) . "\n";
echo sprintf("%-5s | %-25s | %-15s | %d\n", "", "", "TOTAL", $total);
