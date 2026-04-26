<?php
// Final test - regex XML sanitization
$files = glob('storage/app/imports/*.xlsx');
if (empty($files)) {
    echo "No files\n";
    exit;
}

$zipPath = $files[0];
$zip = new ZipArchive();
$zip->open($zipPath);
$xml = $zip->getFromName('xl/worksheets/sheet1.xml');

// Test original parsing
echo "=== ORIGINAL PARSING ===\n";
echo "XML size: " . strlen($xml) . "\n";

// Check if it can parse
libxml_use_internal_errors(true);
@simplexml_load_string($xml);
if ($err = libxml_get_last_error()) {
    echo "Error parsing original: " . $err->message . "\n";
}
libxml_clear_errors();

// Now test with regex fixes
echo "\n=== AFTER REGEX SANITIZATION ===\n";
$xmlSanitized = preg_replace('/ xmlns[^=]*="[^"]*"/i', '', $xml);
$xmlSanitized = preg_replace('/\s+\w+:[a-z]=/', ' t=', $xmlSanitized);
$xmlSanitized = preg_replace('/\s+\w+:[^=]+="[^"]*"/', '', $xmlSanitized);

echo "New size: " . strlen($xmlSanitized) . "\n";

libxml_use_internal_errors(true);
$parsed = @simplexml_load_string($xmlSanitized);
$err = libxml_get_last_error();
if ($err) {
    echo "Error parsing sanitized: " . $err->message . "\n";
} else {
    echo "✓ Successfully parsed\n";
    echo "Root: " . $parsed->getName() . "\n";

    // Find sheetData
    $found = false;
    foreach ($parsed as $el) {
        if ($el->getName() === 'sheetData') {
            $rowCount = count($el->children());
            echo "sheetData with approx $rowCount rows\n";
            $found = true;
            break;
        }
    }
    if (!$found)
        echo "sheetData NOT FOUND\n";
}
libxml_clear_errors();

$zip->close();
