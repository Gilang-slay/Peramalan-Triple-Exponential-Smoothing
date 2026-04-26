<?php
// Quick test without Laravel bootstrap - just XML parsing logic
$files = glob('storage/app/imports/*.xlsx');
if (empty($files)) {
    echo "No files found\n";
    exit(1);
}

$filePath = $files[0];
$zip = new ZipArchive();
$zip->open($filePath);

$xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml');
if (!$xmlSheet) {
    echo "No worksheet\n";
    exit;
}

echo "Original XML size: " . strlen($xmlSheet) . "\n";

// Apply the regex fixes
$xmlSheet = preg_replace('/ xmlns[^=]*="[^"]*"/i', '', $xmlSheet);
$xmlSheet = preg_replace('/\s+\w+:[a-z]=/', ' t=', $xmlSheet);
$xmlSheet = preg_replace('/\s+\w+:[^=]+="[^"]*"/', '', $xmlSheet);

echo "After regex size: " . strlen($xmlSheet) . "\n";
echo "\nFirst 1500 chars after regex:\n";
echo substr($xmlSheet, 0, 1500) . "\n\n";

$errors = [];
libxml_use_internal_errors(true);
$xml = simplexml_load_string($xmlSheet, NULL, 0, '', true);
if ($xml === false) {
    $errors = libxml_get_errors();
    libxml_clear_errors();
    echo "XML Parse Error(s):\n";
    foreach ($errors as $err) {
        echo "  - " . trim($err->message) . " (Line " . $err->line . ")\n";
    }
} else {
    echo "✓ XML parsed successfully\n";
    echo "Root: " . $xml->getName() . "\n";

    // Count sheetData
    $count = 0;
    foreach ($xml as $el) {
        if ($el->getName() === 'sheetData') {
            $rowCount = 0;
            foreach ($el as $row) {
                $rowCount++;
            }
            echo "sheetData found with $rowCount rows\n";
            break;
        }
        $count++;
    }
    echo "Elements checked: $count\n";
}

$zip->close();
