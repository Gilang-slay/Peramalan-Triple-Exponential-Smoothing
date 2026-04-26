<?php
// Simple test to verify Excel parsing
// This will check what's actually in the Excel file format

$filePath = 'storage/app/imports/test_sample.xlsx';
if (!file_exists($filePath)) {
    echo "Test file not found.\n";
    exit(1);
}

$zip = new ZipArchive();
if (!$zip->open($filePath)) {
    echo "Cannot open Excel file\n";
    exit(1);
}

// Check what files are in the archive
echo "Files in XLSX archive:\n";
for ($i = 0; $i < $zip->numFiles; $i++) {
    echo "  - " . $zip->getNameIndex($i) . "\n";
}

// Try to read worksheet
$xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml');
if ($xmlSheet) {
    echo "\nWorksheet found! Content preview:\n";
    $xml = new SimpleXMLElement($xmlSheet);
    echo "XML Root: " . $xml->getName() . "\n";
    echo "Children count: " . count($xml->children()) . "\n";

    // Show structure
    foreach ($xml->children() as $child) {
        echo "  - " . $child->getName() . " with " . count($child->children()) . " rows\n";
    }
}

$zip->close();
