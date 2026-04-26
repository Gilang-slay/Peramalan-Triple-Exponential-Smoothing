<?php
// Test parsing with existing uploaded Excel file
require_once 'vendor/autoload.php';

$files = glob('storage/app/imports/*.xlsx');
if (empty($files)) {
    echo "No Excel files found\n";
    exit(1);
}

$testFile = $files[0];
echo "Testing with: " . basename($testFile) . "\n";
echo "File size: " . filesize($testFile) . " bytes\n\n";

$zip = new ZipArchive();
if (!$zip->open($testFile)) {
    echo "Cannot open file\n";
    exit(1);
}

$xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml');
if (!$xmlSheet) {
    echo "No worksheet found\n";
    $zip->close();
    exit(1);
}

echo "Worksheet XML size: " . strlen($xmlSheet) . " bytes\n";
echo "\nFirst 2000 chars of worksheet XML:\n";
echo substr($xmlSheet, 0, 2000) . "\n\n";

// Test the parsing logic
echo "Testing xmlns removal:\n";
$xmlSheet = preg_replace('/ xmlns[^=]*="[^"]*"/i', '', $xmlSheet);
echo "After removal, first 500 chars:\n";
echo substr($xmlSheet, 0, 500) . "\n\n";

try {
    $xml = new SimpleXMLElement($xmlSheet);
    echo "✓ XML parsed successfully\n";
    echo "Root element: " . $xml->getName() . "\n\n";

    // Find sheetData element
    $sheetData = null;
    $elementsFound = [];
    foreach ($xml as $element) {
        $elementsFound[] = $element->getName();
        if ($element->getName() === 'sheetData') {
            $sheetData = $element;
            echo "✓ Found sheetData element\n";
            break;
        }
    }

    if ($sheetData === null) {
        echo "✗ sheetData element not found\n";
        echo "Available elements: " . implode(', ', $elementsFound) . "\n";
    } else {
        // Count rows
        $rowCount = 0;
        echo "\nProcessing rows:\n";
        foreach ($sheetData as $row) {
            $rowCount++;
            if ($rowCount <= 5) {
                echo "\nRow $rowCount:\n";
                $cells = [];
                foreach ($row as $cell) {
                    $v = (string) $cell->v;
                    $cells[] = $v;
                    if (count($cells) <= 6) {
                        echo "  Cell: '$v'\n";
                    }
                }
                echo "  Total cells in row: " . count($cells) . "\n";

                // Check non-empty count
                $nonEmpty = count(array_filter($cells));
                echo "  Non-empty cells: $nonEmpty\n";
            }
        }
        echo "\nTotal rows in sheetData: $rowCount\n";
    }
} catch (Exception $e) {
    echo "✗ Parse error: " . $e->getMessage() . "\n";
}

$zip->close();
