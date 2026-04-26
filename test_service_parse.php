<?php
// Test parsing with ImportPenjualanService
require_once 'vendor/autoload.php';

// Initialize Laravel
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$files = glob('storage/app/imports/*.xlsx');
if (empty($files)) {
    echo "No Excel files found\n";
    exit(1);
}

$testFile = $files[0];
echo "Testing file: " . basename($testFile) . "\n";
echo "File size: " . filesize($testFile) . " bytes\n\n";

$service = new \App\Services\ImportPenjualanService();

try {
    echo "Parsing Excel file...\n";
    $data = $service->parseFile($testFile);

    echo "✓ Parse successful!\n";
    echo "Total rows extracted: " . count($data) . "\n\n";

    if (count($data) > 0) {
        echo "First 5 rows:\n";
        for ($i = 0; $i < min(5, count($data)); $i++) {
            echo "\nRow " . ($i + 1) . ":\n";
            echo json_encode($data[$i], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        }
    } else {
        echo "⚠ No rows extracted!\n";
    }
} catch (\Exception $e) {
    echo "✗ Parse failed: " . $e->getMessage() . "\n";
}
