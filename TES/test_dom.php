<?php
// Test DOM parser approach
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

$xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml');
if (!$xmlSheet) {
    echo "No worksheet\n";
    exit;
}

// Use DOM parser  
$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadXML($xmlSheet);
$errors = libxml_get_errors();
libxml_clear_errors();

if (!empty($errors)) {
    echo "✗ DOM Parse errors:\n";
    foreach ($errors as $err) {
        echo "  - " . trim($err->message) . "\n";
    }
} else {
    echo "✓ DOM loaded successfully\n";
}

// Use xpath to find rows
$xpath = new DOMXPath($dom);
$xpath->registerNamespace('ss', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

$rowList = $xpath->query('//ss:row | //row');
echo "Rows found: " . $rowList->length . "\n";

if ($rowList->length > 0) {
    $i = 0;
    foreach ($rowList as $row) {
        $i++;
        if ($i <= 3) {
            echo "\nRow $i:\n";
            $cells = $row->getElementsByTagName('c');
            $cellCount = 0;
            foreach ($cells as $cell) {
                $cellCount++;
                $vList = $cell->getElementsByTagName('v');
                if ($vList->length > 0) {
                    echo "  Cell $cellCount: " . $vList->item(0)->nodeValue . "\n";
                }
                if ($cellCount >= 6)
                    break;
            }
        }
    }
}

$zip->close();
