<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

// Data dari Excel screenshot yang Anda berikan
$excelData = [
    'January 2023' => 483,
    'February 2023' => 469,
    'March 2023' => 584,
    'April 2023' => 1271,
    'May 2023' => 580,
    'June 2023' => 597,
    'July 2023' => 581,
    'August 2023' => 1062,
    'September 2023' => 577,
    'October 2023' => 590,
    'November 2023' => 927,
    'December 2023' => 936,
    'January 2024' => 587,
    'February 2024' => 572,
    'March 2024' => 715,
    'April 2024' => 1604,
    'May 2024' => 750,
    'June 2024' => 721,
    'July 2024' => 727,
    'August 2024' => 1315,
    'September 2024' => 705,
    'October 2024' => 733,
    'November 2024' => 1168,
    'December 2024' => 1187,
    'January 2025' => 683,
    'February 2025' => 691,
    'March 2025' => 882,
    'April 2025' => 1848,
    'May 2025' => 863,
    'June 2025' => 869,
    'July 2025' => 870,
    'August 2025' => 1606,
    'September 2025' => 889,
    'October 2025' => 879,
    'November 2025' => 1419,
    'December 2025' => 1422,
];

// Query data dari database untuk Cotton Combed 16s
$data = DB::table('detail_penjualan as dp')
    ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
    ->join('produk as pr', 'dp.id_produk', '=', 'pr.id')
    ->whereBetween(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')"), ['2023-01-01', '2025-12-31'])
    ->where('pr.nama_produk', 'like', '%cotton%combed%16%')
    ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as tanggal, SUM(dp.jumlah) as qty")
    ->groupBy('tanggal')
    ->orderBy('tanggal')
    ->get();

echo "=== PERBANDINGAN DATA: EXCEL vs DATABASE ===\n\n";
echo sprintf("%-20s | %-15s | %-15s | %-15s\n", "Periode", "Excel (PCS)", "Database (PCS)", "Selisih");
echo str_repeat("-", 70) . "\n";

$hasPerbedaan = false;
foreach ($data as $row) {
    $date = new \DateTime($row->tanggal);
    $monthName = $date->format('F Y');
    $excelValue = $excelData[$monthName] ?? 'N/A';
    $dbValue = $row->qty;
    $selisih = is_numeric($excelValue) ? $dbValue - $excelValue : 'N/A';
    $flag = ($selisih != 0 && $selisih != 'N/A') ? ' ❌' : ' ✓';

    if ($selisih != 0 && $selisih != 'N/A') {
        $hasPerbedaan = true;
    }

    echo sprintf(
        "%-20s | %-15s | %-15s | %-15s %s\n",
        $monthName,
        is_numeric($excelValue) ? $excelValue : 'N/A',
        $dbValue,
        is_numeric($selisih) ? $selisih : 'N/A',
        $flag
    );
}

echo "\n";
if ($hasPerbedaan) {
    echo "❌ ADA PERBEDAAN DATA!\n\n";
    echo "Kemungkinan penyebab:\n";
    echo "1. Rounding/pembulatan yang berbeda saat import\n";
    echo "2. Data duplikat atau yang terhapus saat proses import\n";
    echo "3. Filter atau kondisi yang berbeda saat aggregasi\n";
    echo "4. Satuan yang berbeda (misalnya: carton vs PCS)\n";
} else {
    echo "✅ DATA SAMA, TIDAK ADA PERBEDAAN\n";
}
