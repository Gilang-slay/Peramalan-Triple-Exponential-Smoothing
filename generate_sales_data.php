<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Carbon\Carbon;

try {
    echo "Starting sales data generation...\n";

    // Get all products
    $products = Produk::all();

    if ($products->isEmpty()) {
        echo "Error: No products found. Please run DatabaseSeeder first.\n";
        exit(1);
    }

    echo "Found " . count($products) . " products\n";

    $baseDate = Carbon::create(2023, 1, 1);
    $endDate = Carbon::create(2025, 12, 31);
    $noCounter = 1;
    $totalCreated = 0;

    while ($baseDate <= $endDate) {
        // Generate 2-5 sales transactions per day
        $transactionsPerDay = rand(2, 5);

        for ($i = 0; $i < $transactionsPerDay; $i++) {
            $noPenjualan = 'INV-' . $baseDate->format('Ymd') . '-' . str_pad($noCounter++, 4, '0', STR_PAD_LEFT);

            // Create penjualan record
            $penjualan = Penjualan::create([
                'no_penjualan' => $noPenjualan,
                'tanggal_penjualan' => $baseDate->copy()->addHours(rand(8, 17))->addMinutes(rand(0, 59)),
                'total_belanja' => 0
            ]);

            // Add 1-4 products per transaction
            $itemCount = rand(1, 4);
            $totalBelanja = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();

                // Seasonal multiplier
                $month = $baseDate->month;
                $seasonalMultiplier = 1;

                if (in_array($month, [11, 12, 1])) {
                    $seasonalMultiplier = 1.5;
                } elseif (in_array($month, [6, 7])) {
                    $seasonalMultiplier = 1.2;
                } elseif (in_array($month, [2, 8])) {
                    $seasonalMultiplier = 0.7;
                }

                $baseQuantity = rand(5, 20);
                $quantity = max(1, (int) ($baseQuantity * $seasonalMultiplier));
                $quantity = $quantity + rand(-5, 5);
                $quantity = max(1, $quantity);

                $subtotal = $quantity * $product->harga;

                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_produk' => $product->id,
                    'jumlah' => $quantity,
                    'harga_satuan' => $product->harga,
                    'subtotal' => $subtotal
                ]);

                $totalBelanja += $subtotal;
            }

            $penjualan->update(['total_belanja' => $totalBelanja]);
            $totalCreated++;
        }

        $baseDate->addDay();

        // Print progress every month
        if ($baseDate->day === 1) {
            echo "Generated data up to: " . $baseDate->format('M Y') . " (" . $totalCreated . " transactions)\n";
        }
    }

    echo "\n✅ Sample sales data generated successfully!\n";
    echo "📊 Total penjualan transactions: " . Penjualan::count() . "\n";

} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
