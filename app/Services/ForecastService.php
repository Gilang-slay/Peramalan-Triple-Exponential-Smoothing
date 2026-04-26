<?php

namespace App\Services;

use App\Models\Produk;
use App\Repositories\Contracts\ForecastRepository;
use Carbon\Carbon;

class ForecastService
{
    protected $forecastRepository;
    protected $TripleExponentialSmoothingService;

    public function __construct(ForecastRepository $forecastRepository)
    {
        $this->forecastRepository = $forecastRepository;
    }

    /**
     * Get all products for selection
     */
    public function getAllProducts()
    {
        return $this->forecastRepository->getAllProducts();
    }

    /**
     * Get data based on forecast type (total or by product)
     * Retrieves data from start_date to end_date
     */
    private function getHistoricalData($validated)
    {
        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        if ($validated['forecast_type'] === 'total') {
            $dataValue = $this->forecastRepository->getMonthlyTotalSales($startDate, $endDate);
            $dataQuantity = $this->forecastRepository->getMonthlyTotalQuantity($startDate, $endDate);
            $forecastLabel = 'Total Penjualan';
            $produk_nama = 'Total Penjualan Keseluruhan';
            $product = null;
        } else {
            $dataValue = $this->forecastRepository->getMonthlySalesByProduct($validated['produk_id'], $startDate, $endDate);
            $dataQuantity = $this->forecastRepository->getMonthlyQuantityByProduct($validated['produk_id'], $startDate, $endDate);
            $product = Produk::find($validated['produk_id']);
            $produk_nama = $product ? $product->nama_produk : null;
            $forecastLabel = $produk_nama ? 'Penjualan ' . $produk_nama : 'Penjualan';
        }

        return [
            'dataValue' => $dataValue,
            'dataQuantity' => $dataQuantity,
            'forecastLabel' => $forecastLabel,
            'produk_nama' => $produk_nama,
            'product' => $product,
        ];
    }

    /**
     * Prepare fitted forecast combined data
     */
    private function prepareFittedForecast($resultValue, $resultQuantity, $dataValue, $dataQuantity, $validated)
    {
        $fittedForecastCombined = [];
        // Start from the provided start_date
        $startDate = Carbon::createFromFormat('Y-m-d', $validated['start_date'])->startOfMonth();

        foreach ($resultValue['fitted_values'] as $index => $fittedValue) {
            $fittedDate = $startDate->copy()->addMonths($index);
            $fittedQuantity = $resultQuantity['fitted_values'][$index] ?? 0;
            $actualValue = $dataValue['values'][$index] ?? 0;
            $actualQuantity = $dataQuantity['values'][$index] ?? 0;

            $fittedForecastCombined[] = [
                'period' => $index + 1,
                'date' => $fittedDate->format('Y-m'),
                'actual_value' => round($actualValue, 2),
                'forecast_value' => round($fittedValue, 2),
                'actual_quantity' => round($actualQuantity, 0),
                'forecast_quantity' => round($fittedQuantity, 0),
            ];
        }

        // Filter: Remove 2023 data (initialization period only - not for display)
        return array_values(array_filter($fittedForecastCombined, function ($item) {
            $year = (int) substr($item['date'], 0, 4);
            return $year >= 2024;
        }));
    }

    /**
     * Prepare future forecast data
     * Starts from the month after end_date
     */
    private function prepareForecast($resultValue, $resultQuantity, $validated)
    {
        $forecastCombined = [];
        // Start forecast from the month after end_date
        $endDate = Carbon::createFromFormat('Y-m-d', $validated['end_date'])->endOfMonth();
        $lastDate = $endDate->copy()->startOfMonth();

        foreach ($resultValue['forecast'] as $index => $forecastItem) {
            $forecastDate = $lastDate->copy()->addMonths($forecastItem['period']);
            $quantityForecast = $resultQuantity['forecast'][$index] ?? null;

            $forecastCombined[] = [
                'period' => $index + 1,
                'date' => $forecastDate->format('Y-m'),
                'forecast_value' => round($forecastItem['forecast'], 2),
                'forecast_quantity' => round($quantityForecast['forecast'] ?? 0, 0),
                'lower_bound_value' => round($forecastItem['lower_bound'], 2),
                'upper_bound_value' => round($forecastItem['upper_bound'], 2),
                'lower_bound_quantity' => round($quantityForecast['lower_bound'] ?? 0, 0),
                'upper_bound_quantity' => round($quantityForecast['upper_bound'] ?? 0, 0),
            ];
        }

        return $forecastCombined;
    }

    /**
     * Run forecast calculation
     */
    public function runForecast($validated)
    {
        // Get historical data (all from 2023)
        $historicalData = $this->getHistoricalData($validated);

        if (empty($historicalData['dataValue']['values']) || empty($historicalData['dataQuantity']['values'])) {
            return [
                'success' => false,
                'message' => 'Tidak ada data penjualan'
            ];
        }

        // Run TES for both value and quantity
        $serviceValue = new TripleExponentialSmoothingService(
            $historicalData['dataValue']['values'],
            $validated['alpha'],
            $validated['beta'],
            $validated['gamma']
        );

        $serviceQuantity = new TripleExponentialSmoothingService(
            $historicalData['dataQuantity']['values'],
            $validated['alpha'],
            $validated['beta'],
            $validated['gamma']
        );

        $resultValue = $serviceValue->forecast($validated['forecast_periods']);
        $resultQuantity = $serviceQuantity->forecast($validated['forecast_periods']);

        $metricsValue = $serviceValue->getAccuracyMetrics($historicalData['dataValue']['values'], $resultValue['fitted_values']);
        $metricsQuantity = $serviceQuantity->getAccuracyMetrics($historicalData['dataQuantity']['values'], $resultQuantity['fitted_values']);

        // Prepare data
        $fittedForecastCombined = $this->prepareFittedForecast($resultValue, $resultQuantity, $historicalData['dataValue'], $historicalData['dataQuantity'], $validated);
        $forecastCombined = $this->prepareForecast($resultValue, $resultQuantity, $validated);

        // Forecast starts from month after end_date
        $endDate = Carbon::createFromFormat('Y-m-d', $validated['end_date'])->endOfMonth();
        $forecastStartDate = $endDate->copy()->addMonth(1)->startOfMonth()->format('Y-m-d');

        $responseData = [
            'success' => true,
            'forecast_label' => $historicalData['forecastLabel'],
            'forecast_type' => $validated['forecast_type'],
            'produk_id' => $validated['produk_id'] ?? null,
            'produk_nama' => $historicalData['produk_nama'],
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'forecast_start' => $forecastStartDate,
            'parameters' => [
                'alpha' => $validated['alpha'],
                'beta' => $validated['beta'],
                'gamma' => $validated['gamma'],
                'periods' => $validated['forecast_periods'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ],
            'metrics_value' => $metricsValue,
            'metrics_quantity' => $metricsQuantity,
            'fitted_forecast' => $fittedForecastCombined,
            'forecast' => $forecastCombined,
            'historical_data_value' => [
                'dates' => $historicalData['dataValue']['dates'],
                'values' => $historicalData['dataValue']['values']
            ],
            'historical_data_quantity' => [
                'dates' => $historicalData['dataQuantity']['dates'],
                'values' => $historicalData['dataQuantity']['values']
            ],
            'seasonal_indices' => array_map(fn($v) => round($v, 4), $resultValue['seasonal_indices']),
        ];

        // Prepare session data
        $sessionData = [
            'success' => true,
            'forecast_label' => $historicalData['forecastLabel'],
            'forecast_type' => $validated['forecast_type'],
            'produk_id' => $validated['produk_id'] ?? null,
            'produk_nama' => $historicalData['produk_nama'],
            'timestamp' => now()->format('Y-m-d H:i:s'),
            'forecast_start' => $forecastStartDate,
            'parameters' => [
                'alpha' => $validated['alpha'],
                'beta' => $validated['beta'],
                'gamma' => $validated['gamma'],
                'periods' => $validated['forecast_periods'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ],
            'metrics_value' => $metricsValue,
            'metrics_quantity' => $metricsQuantity,
            'fitted_forecast' => $fittedForecastCombined,
            'forecast' => $forecastCombined,
        ];

        // Store results
        $this->forecastRepository->createForecastResult([
            'forecast_label' => $historicalData['forecastLabel'],
            'forecast_type' => $validated['forecast_type'],
            'product_id' => $validated['produk_id'] ?? null,
            'product_name' => $historicalData['produk_nama'],
            'forecast_timestamp' => now(),
            'forecast_start' => $forecastStartDate,
            'parameters' => [
                'alpha' => $validated['alpha'],
                'beta' => $validated['beta'],
                'gamma' => $validated['gamma'],
                'periods' => $validated['forecast_periods'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ],
            'metrics_value' => $metricsValue,
            'metrics_quantity' => $metricsQuantity,
            'fitted_forecast' => $fittedForecastCombined,
            'forecast' => $forecastCombined,
            'historical_data_value' => $historicalData['dataValue'],
            'historical_data_quantity' => $historicalData['dataQuantity'],
            'seasonal_indices' => array_map(fn($v) => round($v, 4), $resultValue['seasonal_indices']),
        ]);

        return [
            'success' => true,
            'response' => $responseData,
            'session' => $sessionData,
        ];
    }

    /**
     * Get latest forecast result
     */
    public function getLatestForecastResult()
    {
        return $this->forecastRepository->getLatestForecastResult();
    }

    /**
     * Get the earliest date from historical data
     */
    public function getEarliestHistoricalDate()
    {
        $date = $this->forecastRepository->getEarliestHistoricalDate();
        if ($date) {
            return Carbon::parse($date)->format('Y-m-d');
        }
        return null;
    }
}
