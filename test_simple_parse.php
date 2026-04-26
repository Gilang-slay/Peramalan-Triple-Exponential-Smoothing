<?php
// Direct test without Laravel bootstrap
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create and save test file
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Tanggal');
$sheet->setCellValue('C1', 'Nama Produk');
$sheet->setCellValue('D1', 'Warna');
$sheet->setCellValue('E1', 'Jumlah');
$sheet->setCellValue('F1', 'Harga Satuan');

// Sample data
$sheet->setCellValue('A2', '1');
$sheet->setCellValue('B2', '2026-02-20');
$sheet->setCellValue('C2', 'Produk A');
$sheet->setCellValue('D2', 'Merah');
$sheet->setCellValue('E2', '10');
$sheet->setCellValue('F2', '50000');

@mkdir('storage/app/imports', 0755, true);
$testFile = 'storage/app/imports/test.xlsx';

$writer = new Xlsx($spreadsheet);
$writer->save($testFile);

echo "Test file created\n";

// Now test the parser code directly
$zip = new ZipArchive();
$zip->open($testFile);

$xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml');
echo "XMLSheet found: " . ($xmlSheet ? 'YES' : 'NO') . "\n";

if ($xmlSheet) {
    // Show first 1000 chars of XML
    echo "\nFirst 1000 chars of XML:\n";
    echo substr($xmlSheet, 0, 1000) . "\n\n";

    // Try parsing
    $xmlSheet = preg_replace('/ xmlns[^=]*="[^"]*"/i', '', $xmlSheet);
    echo "After removing xmlns:\n";
    echo substr($xmlSheet, 0, 500) . "\n\n";

    try {
        $xml = new SimpleXMLElement($xmlSheet);
        echo "XML parsed successfully\n";
        echo "Root element: " . $xml->getName() . "\n";

        // Find sheetData
        $found = false;
        foreach ($xml as $element) {
            if ($element->getName() === 'sheetData') {
                echo "Found sheetData\n";
                $rowCount = 0;
                foreach ($element as $row) {
                    $rowCount++;
                    echo "  Row $rowCount: ";
                    foreach ($row as $cell) {
                        echo (string) $cell->v . " | ";
                    }
                    echo "\n";
                    if ($rowCount >= 2)
                        break;
                }
                $found = true;
                break;
            }
        }

        if (!$found) {
            echo "sheetData not found\n";
            echo "Available elements:\n";
            foreach ($xml as $element) {
                echo "  - " . $element->getName() . "\n";
            }
        }
    } catch (Exception $e) {
        echo "Parse error: " . $e->getMessage() . "\n";
    }
}

$zip->close();
echo "\nDone\n";
