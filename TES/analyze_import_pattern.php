<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== CHECK POLA IMPORT DATA ===\n\n";

// Data yang benar dari Excel (berdasarkan screenshot)
$expectedMapping = [
    'Cotton Combed 16s' => [
        104 => 'Putih',
        105 => 'Hitam',
        106 => 'Biru Tosca',
        107 => 'Merah',
        108 => 'Kream',
    ],
    'Cotton Combed 20s' => [
        109 => 'Putih',
        110 => 'Hitam',
        111 => 'Biru Tosca',
        112 => 'Merah',
        113 => 'Kream',
    ],
    'Cotton Combed 24s' => [
        114 => 'Putih',
        115 => 'Hitam',
        116 => 'Biru Tosca',
        117 => 'Merah',
        118 => 'Kream',
    ],
    'Cotton Combed 30s' => [
        119 => 'Putih',
        120 => 'Hitam',
        121 => 'Biru Tosca',
        122 => 'Merah',
        123 => 'Kream',
    ],
];

// Mapping dari jumlah ke product_id (berdasarkan urutan di penjualan)
$quantityToProductMap = [];

// Dari Excel screenshot:
// Urutan selalu: Putih (129), Hitam (128), Tosca (80), Merah (68), Kream (78)
$orderSequence = ['Putih', 'Hitam', 'Biru Tosca', 'Merah', 'Kream'];

echo "Pola urutan import: " . implode(", ", $orderSequence) . "\n\n";

// Check detail transaction lebih lengkap
$transactions = DB::table('penjualan as p')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->selectRaw("p.id as penjualan_id, p.tanggal_penjualan, COUNT(DISTINCT pr.nama_produk) as jumlah_produk_type, COUNT(*) as jumlah_items")
    ->join('detail_penjualan as dp', 'p.id', '=', 'dp.id_penjualan')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->groupBy('p.id', 'p.tanggal_penjualan')
    ->orderBy('p.tanggal_penjualan')
    ->get();

echo sprintf("%-15s | %-25s | %-15s | %-12s\n", "Penjualan ID", "Tanggal", "Jenis Produk", "Jumlah Items");
echo str_repeat("-", 70) . "\n";

foreach ($transactions as $txn) {
    // Get detail items
    $items = DB::table('detail_penjualan as dp')
        ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
        ->where('dp.id_penjualan', $txn->penjualan_id)
        ->selectRaw("dp.jumlah, pr.nama_produk, dp.id_produk")
        ->orderBy('dp.id')
        ->get();

    $prodNames = implode(", ", $items->pluck('nama_produk')->toArray());
    $quantities = implode(", ", $items->pluck('jumlah')->toArray());

    echo sprintf("%-15d | %-25s | %-15s | %s\n", $txn->penjualan_id, $txn->tanggal_penjualan, $prodNames, $quantities);
}

echo "\n=== ANALISIS ===\n";
echo "Setiap transaksi memiliki 5 item dengan product_id sama (Putih)\n";
echo "Tapi jumlahnya berbeda: 129, 128, 80, 68, 78\n";
echo "Ini pasti urutan: Putih, Hitam, Tosca, Merah, Kream\n";
