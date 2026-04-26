<?php
// Create test Excel file and test parsing
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create a new spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Add header row
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Nama Produk');
$sheet->setCellValue('D1', 'Warna');
$sheet->setCellValue('E1', 'Jumlah');
$sheet->setCellValue('F1', 'Harga Satuan');

// Add sample data rows
$rows = [
    ['1', '2026-02-20', 'Produk A', 'Merah', '10', '50000'],
    ['2', '2026-02-20', 'Produk B', 'Biru', '5', '75000'],
    ['3', '2026-02-21', 'Produk C', 'Hijau', '15', '60000'],
];

$rowNum = 2;
foreach ($rows as $row) {
    $sheet->setCellValue('A' . $rowNum, $row[0]);
    $sheet->setCellValue('B' . $rowNum, $row[1]);
    $sheet->setCellValue('C' . $rowNum, $row[2]);
    $sheet->setCellValue('D' . $rowNum, $row[3]);
    $sheet->setCellValue('E' . $rowNum, $row[4]);
    $sheet->setCellValue('F' . $rowNum, $row[5]);
    $rowNum++;
}

// Ensure storage directory exists
@mkdir('storage/app/imports', 0755, true);

// Save file
$writer = new Xlsx($spreadsheet);
$testFile = 'storage/app/imports/test_sample.xlsx';
$writer->save($testFile);

echo "✓ Test file created: $testFile\n";
echo "File size: " . filesize($testFile) . " bytes\n\n";

// Now test parsing
echo "Testing parseExcel...\n";

// Load laravel
$app = require_once 'bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$service = new \App\Services\ImportPenjualanService();

try {
    $data = $service->parseFile($testFile);
    echo "✓ Parse successful!\n";
    echo "Total rows extracted: " . count($data) . "\n\n";

    if (count($data) > 0) {
        echo "First row:\n";
        echo json_encode($data[0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
    }

    // Test validation
    $validation = $service->validateData($data);
    echo "Validation result:\n";
    echo "  Valid: " . ($validation['valid'] ? 'YES' : 'NO') . "\n";
    echo "  Total rows: " . $validation['total_rows'] . "\n";
    echo "  Valid rows: " . $validation['valid_rows'] . "\n";

    if (!empty($validation['errors'])) {
        echo "\nErrors:\n";
        print_r($validation['errors']);
    }
} catch (\Exception $e) {
    echo "✗ Parse failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}
