<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\DB;

echo "=== FIX DATA PRODUCT_ID YANG SALAH ===\n\n";

// Mapping warna untuk setiap size Cotton Combed
$colorMapping = [
    'Cotton Combed 16s' => [
        1 => 104, // Putih
        2 => 105, // Hitam
        3 => 106, // Biru Tosca
        4 => 107, // Merah
        5 => 108, // Kream
    ],
    'Cotton Combed 20s' => [
        1 => 109, // Putih
        2 => 110, // Hitam
        3 => 111, // Biru Tosca
        4 => 112, // Merah
        5 => 113, // Kream
    ],
    'Cotton Combed 24s' => [
        1 => 114, // Putih
        2 => 115, // Hitam
        3 => 116, // Biru Tosca
        4 => 117, // Merah
        5 => 118, // Kream
    ],
    'Cotton Combed 30s' => [
        1 => 119, // Putih
        2 => 120, // Hitam
        3 => 121, // Biru Tosca
        4 => 122, // Merah
        5 => 123, // Kream
    ],
];

// Get semua penjualan yang perlu di-fix
$penjualanList = DB::table('penjualan as p')
    ->distinct()
    ->join('detail_penjualan as dp', 'p.id', '=', 'dp.id_penjualan')
    ->pluck('p.id');

echo "Total penjualan yang perlu di-fix: " . count($penjualanList) . "\n\n";

$fixCount = 0;
$updateCount = 0;

foreach ($penjualanList as $penjualanId) {
    // Get all items for this penjualan, grouped by Cotton Combed size
    $sizes = ['Cotton Combed 16s', 'Cotton Combed 20s', 'Cotton Combed 24s', 'Cotton Combed 30s'];

    foreach ($sizes as $size) {
        // Get items untuk size ini
        $items = DB::table('detail_penjualan as dp')
            ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
            ->where('dp.id_penjualan', $penjualanId)
            ->whereRaw("pr.nama_produk LIKE ?", ['%' . $size . '%'])
            ->orderBy('dp.id', 'asc')
            ->get(['dp.id', 'dp.jumlah', 'pr.nama_produk', 'dp.id_produk']);

        // Jika ada 5 items (untuk 5 warna), fix semuanya
        if (count($items) == 5) {
            $colorIndex = 1;
            foreach ($items as $item) {
                $correctProductId = $colorMapping[$size][$colorIndex] ?? null;

                if ($correctProductId && $item->id_produk != $correctProductId) {
                    // Update product_id
                    DB::table('detail_penjualan')
                        ->where('id', $item->id)
                        ->update(['id_produk' => $correctProductId]);

                    $updateCount++;
                    $fixCount++;

                    echo sprintf(
                        "✓ Updated detail_penjualan ID %d: qty=%d, dari id_produk %d → %d (%s)\n",
                        $item->id,
                        $item->jumlah,
                        $item->id_produk,
                        $correctProductId,
                        $size . ' Color ' . $colorIndex
                    );
                }

                $colorIndex++;
            }
        }
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "✓ SELESAI! Total " . $fixCount . " records di-update\n";

// Verify hasil
echo "\n=== VERIFIKASI HASIL ===\n\n";

$verifyJan2023 = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = '2023-01'")
    ->where('pr.nama_produk', '=', 'Cotton Combed 16s Putih')
    ->selectRaw("SUM(dp.jumlah) as total_qty")
    ->first();

echo "✓ Cotton Combed 16s Putih - January 2023: " . $verifyJan2023->total_qty . " PCS\n";
echo "  Expected dari Excel: 129 PCS\n";
echo "  Status: " . ($verifyJan2023->total_qty == 129 ? "✅ BENAR!" : "❌ MASIH SALAH") . "\n";
