<?php
// Ultra-simple test without Laravel
$files = glob('storage/app/imports/*.xlsx');
if (!$files) {
    echo "No files\n";
    exit;
}

$zipPath = $files[0];
$zip = new ZipArchive();
if (!$zip->open($zipPath)) {
    echo "Cannot open\n";
    exit;
}

$xml = $zip->getFromName('xl/worksheets/sheet1.xml');
if (!$xml) {
    echo "No worksheet\n";
    exit;
}

// Apply fixes
$xml = preg_replace('/ xmlns[^=]*="[^"]*"/i', '', $xml);
$xml = preg_replace('/\s?[a-z]+:[a-zA-Z]+="[^"]*"/', '', $xml);

// Try to parse
try {
    $parsed = new SimpleXMLElement($xml);
    echo "✓ Parse OK\n";
    echo "Root: " . $parsed->getName() . "\n";

    // Find sheetData
    foreach ($parsed as $el) {
        if ($el->getName() === 'sheetData') {
            $rows = $el->children();
            echo "Rows found: " . count($rows) . "\n";

            // Show first 3 rows
            $i = 0;
            foreach ($rows as $row) {
                $i++;
                if ($i <= 3) {
                    $cells = [];
                    foreach ($row as $cell) {
                        $cells[] = (string) $cell->v;
                    }
                    echo "Row $i: " . count($cells) . " cells | " . implode(" | ", array_slice($cells, 0, 6)) . "\n";
                }
            }
            break;
        }
    }
} catch (Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}

$zip->close();
