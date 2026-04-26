<?php
require 'vendor/autoload.php';

use App\Services\ImportPenjualanService;

// Test parseExcel with a sample file
$service = new ImportPenjualanService();

// Create a test Excel file using PhpSpreadsheet
$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Add header
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Nama Produk');
$sheet->setCellValue('D1', 'Warna');
$sheet->setCellValue('E1', 'Jumlah');
$sheet->setCellValue('F1', 'Harga Satuan');

// Add test data
$sheet->setCellValue('A2', '1');
$sheet->setCellValue('B2', '2026-02-20');
$sheet->setCellValue('C2', 'Product A');
$sheet->setCellValue('D2', 'Red');
$sheet->setCellValue('E2', '10');
$sheet->setCellValue('F2', '50000');

$sheet->setCellValue('A3', '2');
$sheet->setCellValue('B3', '2026-02-20');
$sheet->setCellValue('C3', 'Product B');
$sheet->setCellValue('D3', 'Blue');
$sheet->setCellValue('E3', '5');
$sheet->setCellValue('F3', '75000');

// Save test file
$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
$testFile = storage_path('app/imports/test_sample.xlsx');
$writer->save($testFile);

// Test parsing
try {
    $data = $service->parseFile($testFile);
    echo "✓ Parse successful!\n";
    echo "Total rows extracted: " . count($data) . "\n";
    echo "\nData extracted:\n";
    print_r($data);
} catch (\Exception $e) {
    echo "✗ Parse failed: " . $e->getMessage() . "\n";
}
