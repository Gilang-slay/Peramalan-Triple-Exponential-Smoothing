<?php

require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$productName = 'Kaos Polos Hitam Cotton Combed 16s';

$rows = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereBetween(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')"), ['2023-01-01', '2024-12-31'])
    ->where('pr.nama_produk', '=', $productName)
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as bulan, SUM(dp.jumlah) as qty")
    ->groupBy('bulan')
    ->orderBy('bulan')
    ->get();

if ($rows->count() < 24) {
    echo "Data tidak cukup. Ditemukan {$rows->count()} bulan, butuh minimal 24 bulan.\n";
    exit(1);
}

$values = [];
foreach ($rows as $row) {
    $values[] = (float) $row->qty;
}

$year1 = array_slice($values, 0, 12);
$year2 = array_slice($values, 12, 12);

$perRowDiv12 = [];
for ($i = 0; $i < 12; $i++) {
    $perRowDiv12[] = ($year2[$i] - $year1[$i]) / 12;
}

$sumYear1 = array_sum($year1);
$sumYear2 = array_sum($year2);

$methodExcelStyle = array_sum($perRowDiv12) / 12;
$methodAvgYear = (($sumYear2 / 12) - ($sumYear1 / 12)) / 12;
$methodTotal = ($sumYear2 - $sumYear1) / 144;

echo "=== VALIDASI TREND AWAL (EXCEL STYLE) ===\n";
echo "Produk: {$productName}\n\n";

echo "Bulan | Year1 | Year2 | Y2-Y1 | (Y2-Y1)/12\n";
echo str_repeat('-', 52) . "\n";

for ($i = 0; $i < 12; $i++) {
    $diff = $year2[$i] - $year1[$i];
    printf(
        "%5d | %5.0f | %5.0f | %5.0f | %10.6f\n",
        $i + 1,
        $year1[$i],
        $year2[$i],
        $diff,
        $perRowDiv12[$i]
    );
}

echo str_repeat('-', 52) . "\n";
echo "Sum Year1: {$sumYear1}\n";
echo "Sum Year2: {$sumYear2}\n\n";

echo "Metode A (AVERAGE((Y2-Y1)/12)):  " . number_format($methodExcelStyle, 6, '.', '') . "\n";
echo "Metode B ((AVG2-AVG1)/12):       " . number_format($methodAvgYear, 6, '.', '') . "\n";
echo "Metode C ((SUM2-SUM1)/144):      " . number_format($methodTotal, 6, '.', '') . "\n\n";

echo "Hasil dibulatkan 2 desimal: " . number_format($methodExcelStyle, 2, '.', '') . "\n";
