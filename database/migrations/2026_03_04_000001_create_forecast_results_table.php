<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forecast_results', function (Blueprint $table) {
            $table->id();
            $table->string('forecast_label');
            $table->enum('forecast_type', ['total', 'produk'])->default('total');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->timestamp('forecast_timestamp');
            $table->json('parameters'); // Simpan alpha, beta, gamma, periods
            $table->json('metrics_value')->nullable();
            $table->json('metrics_quantity')->nullable();
            $table->json('fitted_forecast'); // Historical data
            $table->json('forecast'); // Future forecast
            $table->json('historical_data_value')->nullable();
            $table->json('historical_data_quantity')->nullable();
            $table->json('seasonal_indices')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('produk')->onDelete('set null');
            $table->index('forecast_type');
            $table->index('product_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecast_results');
    }
};
