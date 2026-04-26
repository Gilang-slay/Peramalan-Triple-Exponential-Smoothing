<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== DETAIL RAW DATA DI DATABASE - 2023-01-01 COTTON COMBED 16S PUTIH ===\n\n";

$rawData = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE(p.tanggal_penjualan) = '2023-01-01'")
    ->where('pr.nama_produk', '=', 'Cotton Combed 16s Putih')
    ->select('p.id as penjualan_id', 'p.tanggal_penjualan', 'pr.nama_produk', 'dp.jumlah', 'dp.harga_satuan')
    ->get();

echo "Jumlah row/item: " . count($rawData) . "\n\n";
echo sprintf("%-15s | %-25s | %-12s\n", "Penjualan ID", "Produk", "Jumlah");
echo str_repeat("-", 55) . "\n";

$totalQty = 0;
foreach ($rawData as $row) {
    echo sprintf("%-15d | %-25s | %d\n", $row->penjualan_id, $row->nama_produk, $row->jumlah);
    $totalQty += $row->jumlah;
}
echo str_repeat("-", 55) . "\n";
echo sprintf("%d items, Total: %d PCS\n", count($rawData), $totalQty);
