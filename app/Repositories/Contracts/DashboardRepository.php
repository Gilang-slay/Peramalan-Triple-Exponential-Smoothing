<?php

namespace App\Repositories\Contracts;

interface DashboardRepository
{
    /**
     * Get total products count
     */
    public function getTotalProducts();

    /**
     * Get total sales (all time)
     */
    public function getTotalSales();

    /**
     * Get sales within date range
     */
    public function getSalesByDateRange($startDate, $endDate);

    /**
     * Get transaction count within date range
     */
    public function getTransactionCountByDateRange($startDate, $endDate);
}
