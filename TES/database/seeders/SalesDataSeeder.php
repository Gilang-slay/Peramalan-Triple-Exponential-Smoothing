<?php

namespace Database\Seeders;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SalesDataSeeder extends Seeder
{
    /**
     * Seed sales data from Jan 2023 to Dec 2025
     * Generate 36 months of realistic sales data with seasonal patterns
     */
    public function run()
    {
        // Get all products
        $products = Produk::all();

        if ($products->isEmpty()) {
            $this->command->error('No products found. Please run DatabaseSeeder first.');
            return;
        }

        $baseDate = Carbon::create(2023, 1, 1);
        $endDate = Carbon::create(2025, 12, 31);
        $noCounter = 1;

        while ($baseDate <= $endDate) {
            // Generate 2-5 sales transactions per day
            $transactionsPerDay = rand(2, 5);

            for ($i = 0; $i < $transactionsPerDay; $i++) {
                $noPenjualan = 'INV-' . $baseDate->format('Ymd') . '-' . str_pad($noCounter++, 4, '0', STR_PAD_LEFT);

                // Create penjualan record
                $penjualan = Penjualan::create([
                    'no_penjualan' => $noPenjualan,
                    'tanggal_penjualan' => $baseDate->copy()->addHours(rand(8, 17))->addMinutes(rand(0, 59)),
                    'total_belanja' => 0 // Will be updated after detail
                ]);

                // Add 1-4 products per transaction
                $itemCount = rand(1, 4);
                $totalBelanja = 0;

                for ($j = 0; $j < $itemCount; $j++) {
                    $product = $products->random();

                    // Seasonal multiplier - higher in certain months
                    $month = $baseDate->month;
                    $seasonalMultiplier = 1;

                    // Peak seasons
                    if (in_array($month, [11, 12, 1])) { // Nov, Dec, Jan - high season
                        $seasonalMultiplier = 1.5;
                    } elseif (in_array($month, [6, 7])) { // Jun, Jul - mid season
                        $seasonalMultiplier = 1.2;
                    } elseif (in_array($month, [2, 8])) { // Feb, Aug - low season
                        $seasonalMultiplier = 0.7;
                    }

                    // Quantity with seasonal variation
                    $baseQuantity = rand(5, 20);
                    $quantity = max(1, (int) ($baseQuantity * $seasonalMultiplier));

                    // Add some randomness (±20%)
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

                // Update total belanja
                $penjualan->update(['total_belanja' => $totalBelanja]);
            }

            $baseDate->addDay();
        }

        $this->command->info('Sample sales data generated successfully (Jan 2023 - Dec 2025)');
        $this->command->info('Total records created: ' . Penjualan::count() . ' penjualan');
    }
}
