<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== DETAIL TRANSAKSI JANUARY 2023 - COTTON COMBED 16S PUTIH ===\n\n";

// Get detail transaction
$transactions = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('dp.id_produk', 104) // Cotton Combed 16s Putih
    ->select('p.tanggal_penjualan', 'pr.nama_produk', 'pr.warna', 'dp.jumlah', 'dp.harga_satuan')
    ->orderBy('p.tanggal_penjualan', 'asc')
    ->get();

echo sprintf("%-12s | %-25s | %-10s | %-15s | %-10s\n", "Tanggal", "Produk", "Warna", "Qty (PCS)", "Harga/Unit");
echo str_repeat("-", 80) . "\n";

$total = 0;
$transactionCount = 0;

foreach ($transactions as $txn) {
    echo sprintf(
        "%-12s | %-25s | %-10s | %-15d | %s\n",
        $txn->tanggal_penjualan,
        substr($txn->nama_produk, 0, 25),
        $txn->warna,
        $txn->jumlah,
        number_format($txn->harga_satuan, 0, ',', '.')
    );
    $total += $txn->jumlah;
    $transactionCount++;
}

echo str_repeat("-", 80) . "\n";
echo sprintf("Total transaksi: %d | Total Qty: %d PCS\n", $transactionCount, $total);

echo "\n=== BREAKDOWN PER HARI ===\n\n";

$perDay = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('dp.id_produk', 104) // Cotton Combed 16s Putih
    ->selectRaw("DATE(p.tanggal_penjualan) as hari, COUNT(*) as jumlah_transaksi, SUM(dp.jumlah) as total_qty")
    ->groupBy(DB::raw("DATE(p.tanggal_penjualan)"))
    ->orderBy('hari')
    ->get();

echo sprintf("%-12s | %-18s | %-10s\n", "Hari", "Jumlah Transaksi", "Total QTY");
echo str_repeat("-", 45) . "\n";

$grandTotal = 0;
foreach ($perDay as $day) {
    echo sprintf("%-12s | %-18d | %d\n", $day->hari, $day->jumlah_transaksi, $day->total_qty);
    $grandTotal += $day->total_qty;
}

echo str_repeat("-", 45) . "\n";
echo "✓ TOTAL JANUARY 2023: " . $grandTotal . " PCS\n";
