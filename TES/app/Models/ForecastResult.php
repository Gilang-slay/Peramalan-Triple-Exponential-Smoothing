<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForecastResult extends Model
{
    use HasFactory;

    protected $table = 'forecast_results';

    protected $fillable = [
        'forecast_label',
        'forecast_type',
        'product_id',
        'product_name',
        'forecast_timestamp',
        'parameters',
        'metrics_value',
        'metrics_quantity',
        'fitted_forecast',
        'forecast',
        'historical_data_value',
        'historical_data_quantity',
        'seasonal_indices',
    ];

    protected $casts = [
        'parameters' => 'array',
        'metrics_value' => 'array',
        'metrics_quantity' => 'array',
        'fitted_forecast' => 'array',
        'forecast' => 'array',
        'historical_data_value' => 'array',
        'historical_data_quantity' => 'array',
        'seasonal_indices' => 'array',
        'forecast_timestamp' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Produk::class, 'product_id', 'id');
    }

    /**
     * Get the latest forecast for a given type and product
     */
    public static function getLatest($forecastType = 'total', $productId = null)
    {
        $query = self::where('forecast_type', $forecastType);

        if ($productId) {
            $query->where('product_id', $productId);
        }

        return $query->latest('forecast_timestamp')->first();
    }

    /**
     * Get all forecasts by type
     */
    public static function getByType($forecastType = 'total')
    {
        return self::where('forecast_type', $forecastType)
            ->latest('forecast_timestamp')
            ->get();
    }
}
