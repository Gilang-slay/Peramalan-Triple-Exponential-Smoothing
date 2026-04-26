<?php

namespace App\Services;

use App\Repositories\Contracts\ForecastRepository;
use App\Models\Produk;

class ForecastReportService
{
    protected $forecastRepository;

    public function __construct(ForecastRepository $forecastRepository)
    {
        $this->forecastRepository = $forecastRepository;
    }

    /**
     * Get filtered forecast results with pagination per forecast result
     * 1 forecast result = 1 page/table
     */
    public function getFilteredResults(array $filters, $page = 1)
    {
        // Get paginated forecast results (1 per page)
        $results = $this->forecastRepository->getFilteredForecastResults($filters, $perPage = 1, $page);

        if ($results->isEmpty()) {
            return [
                'currentResult' => null,
                'pagination' => [
                    'total' => 0,
                    'current_page' => 1,
                    'last_page' => 1,
                ]
            ];
        }

        // Format the current forecast result with its periods as table rows
        $result = $results->first();
        $currentResult = $this->formatSingleResultForTable($result);

        return [
            'currentResult' => $currentResult,
            'pagination' => [
                'total' => $results->total(),
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
                'has_more' => $results->hasMorePages(),
                'prev_page' => $results->currentPage() > 1 ? $results->currentPage() - 1 : null,
                'next_page' => $results->hasMorePages() ? $results->currentPage() + 1 : null,
            ]
        ];
    }

    /**
     * Get all filtered forecast results for export (no pagination)
     */
    public function getFilteredForExport(array $filters)
    {
        $results = $this->forecastRepository->getFilteredForecastAllResults($filters);
        return $this->formatResultsForTable($results);
    }

    /**
     * Format a single forecast result with all its periods as table rows
     */
    private function formatSingleResultForTable($result)
    {
        // Extract parameters
        $alpha = $result->parameters['alpha'] ?? 0;
        $beta = $result->parameters['beta'] ?? 0;
        $gamma = $result->parameters['gamma'] ?? 0;
        $periode = $result->parameters['periods'] ?? 12;

        // Extract MAPE from metrics_quantity
        $metricsQuantity = json_decode(json_encode($result->metrics_quantity), true);
        $mape = isset($metricsQuantity['mape']) ? round($metricsQuantity['mape'], 2) : 0;

        // Get forecast array
        $forecast = json_decode(json_encode($result->forecast), true);

        // Create table rows for each forecast period
        $tableRows = [];
        foreach ($forecast as $index => $period) {
            $tableRows[] = [
                'no' => $index + 1,
                'tanggal' => $result->forecast_timestamp->format('d-m-Y'),
                'produk' => $result->product_name ?? 'Total',
                'alpha' => $this->formatNumber($alpha),
                'beta' => $this->formatNumber($beta),
                'gamma' => $this->formatNumber($gamma),
                'periode' => $periode,
                'bulan_tahun' => $this->formatBulanTahun($period['date']),
                'forecast' => round($period['forecast_quantity'], 2),
                'mape' => $mape . '%',
            ];
        }

        return [
            'forecast_id' => $result->id,
            'tanggal_peramalan' => $result->forecast_timestamp->format('d-m-Y'),
            'produk' => $result->product_name ?? 'Total Penjualan',
            'alpha' => $this->formatNumber($alpha),
            'beta' => $this->formatNumber($beta),
            'gamma' => $this->formatNumber($gamma),
            'periode' => $periode,
            'mape' => $mape . '%',
            'tableRows' => $tableRows,
        ];
    }

    /**
     * Format forecast results into flat table rows for export
     * All ForecastResults flattened into individual period rows
     */
    public function formatResultsForTable($results)
    {
        $rows = [];
        $rowNumber = 1;

        foreach ($results as $result) {
            // Extract parameters
            $alpha = $result->parameters['alpha'] ?? 0;
            $beta = $result->parameters['beta'] ?? 0;
            $gamma = $result->parameters['gamma'] ?? 0;
            $periode = $result->parameters['periods'] ?? 12;

            // Extract MAPE from metrics_quantity
            $metricsQuantity = json_decode(json_encode($result->metrics_quantity), true);
            $mape = isset($metricsQuantity['mape']) ? round($metricsQuantity['mape'], 2) : 0;

            // Get forecast array
            $forecast = json_decode(json_encode($result->forecast), true);

            // Create a row for each forecast period
            foreach ($forecast as $period) {
                $rows[] = [
                    'no' => $rowNumber++,
                    'tanggal' => $result->forecast_timestamp->format('d-m-Y'),
                    'produk' => $result->product_name ?? 'Total',
                    'alpha' => $this->formatNumber($alpha),
                    'beta' => $this->formatNumber($beta),
                    'gamma' => $this->formatNumber($gamma),
                    'periode' => $periode,
                    'bulan_tahun' => $this->formatBulanTahun($period['date']),
                    'forecast' => round($period['forecast_quantity'], 2),
                    'mape' => $mape . '%',
                ];
            }
        }

        return $rows;
    }

    /**
     * Format date from '2026-01' to 'Jan-2026' (Indonesian month name)
     */
    private function formatBulanTahun($dateString)
    {
        try {
            $date = \DateTime::createFromFormat('Y-m', $dateString);
            if ($date === false) {
                return $dateString;
            }

            $monthNumber = (int) $date->format('n');
            $year = $date->format('Y');
            $months = [
                1 => 'Jan',
                2 => 'Feb',
                3 => 'Mar',
                4 => 'Apr',
                5 => 'Mei',
                6 => 'Jun',
                7 => 'Jul',
                8 => 'Agu',
                9 => 'Sep',
                10 => 'Okt',
                11 => 'Nov',
                12 => 'Des',
            ];

            return ($months[$monthNumber] ?? $date->format('M')) . '-' . $year;
        } catch (\Exception $e) {
            return $dateString;
        }
    }

    /**
     * Format number - remove trailing zeros (0.2000 -> 0.2, 1.0000 -> 1)
     */
    private function formatNumber($number)
    {
        // Round to 4 decimal places first
        $rounded = round($number, 4);
        // Convert to string and remove trailing zeros
        $str = (string)$rounded;
        if (strpos($str, '.') !== false) {
            $str = rtrim(rtrim($str, '0'), '.');
        }
        return $str;
    }

    /**
     * Get all available products for filtering
     */
    public function getAllProducts()
    {
        return $this->forecastRepository->getAllProducts();
    }
}
