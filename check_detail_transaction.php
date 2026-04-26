<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== DETAIL TRANSAKSI 2023-01-01 UNTUK COTTON COMBED 16S PUTIH ===\n\n";

// Check detail transaction di 2023-01-01 untuk Cotton Combed 16s Putih
$detail = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE(p.tanggal_penjualan) = '2023-01-01'")
    ->where('pr.nama_produk', '=', 'Cotton Combed 16s')
    ->where('pr.warna', '=', 'Putih')
    ->selectRaw("p.id as penjualan_id, p.tanggal_penjualan, pr.nama_produk, pr.warna, dp.jumlah")
    ->orderBy('p.tanggal_penjualan')
    ->get();

if (count($detail) > 0) {
    echo sprintf("%-15s | %-20s | %-15s | %-10s\n", "Tanggal", "Produk", "Warna", "Qty");
    echo str_repeat("-", 65) . "\n";

    $total = 0;
    foreach ($detail as $row) {
        echo sprintf(
            "%-15s | %-20s | %-15s | %d\n",
            $row->tanggal_penjualan,
            $row->nama_produk,
            $row->warna,
            $row->jumlah
        );
        $total += $row->jumlah;
    }
    echo str_repeat("-", 65) . "\n";
    echo sprintf("%-15s | %-20s | %-15s | %d\n", "", "", "TOTAL", $total);
} else {
    echo "❌ TIDAK ADA DATA untuk Cotton Combed 16s Putih di 2023-01-01\n";
}

echo "\n=== CHECK: BERAPA TRANSAKSI PER HARI DI JANUARY 2023 UNTUK PUTIH? ===\n\n";

$perDay = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', '=', 'Cotton Combed 16s')
    ->where('pr.warna', '=', 'Putih')
    ->selectRaw("DATE(p.tanggal_penjualan) as hari, COUNT(*) as jumlah_transaksi, SUM(dp.jumlah) as total_qty")
    ->groupBy(DB::raw("DATE(p.tanggal_penjualan)"))
    ->orderBy('hari')
    ->get();

echo sprintf("%-12s | %-18s | %-10s\n", "Hari", "Jumlah Transaksi", "Total QTY");
echo str_repeat("-", 45) . "\n";

$grandTotal = 0;
foreach ($perDay as $row) {
    echo sprintf("%-12s | %-18d | %-10d\n", $row->hari, $row->jumlah_transaksi, $row->total_qty);
    $grandTotal += $row->total_qty;
}
echo "\n✓ TOTAL JANUARY 2023: " . $grandTotal . " PCS\n";
