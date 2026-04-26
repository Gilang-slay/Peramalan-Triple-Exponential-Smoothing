<?php

namespace App\Repositories\Contracts;

interface ForecastRepository
{
    /**
     * Get all products
     */
    public function getAllProducts();

    /**
     * Get monthly total sales
     */
    public function getMonthlyTotalSales($startDate, $endDate);

    /**
     * Get monthly total quantity
     */
    public function getMonthlyTotalQuantity($startDate, $endDate);

    /**
     * Get monthly sales by product
     */
    public function getMonthlySalesByProduct($productId, $startDate, $endDate);

    /**
     * Get monthly quantity by product
     */
    public function getMonthlyQuantityByProduct($productId, $startDate, $endDate);

    /**
     * Create forecast result in database
     */
    public function createForecastResult(array $data);

    /**
     * Get latest forecast result
     */
    public function getLatestForecastResult();

    /**
     * Get the earliest date from historical penjualan data
     */
    public function getEarliestHistoricalDate();
}
