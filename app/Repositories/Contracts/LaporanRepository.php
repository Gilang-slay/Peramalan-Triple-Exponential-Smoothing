<?php

namespace App\Repositories\Contracts;

interface LaporanRepository
{
    /**
     * Get filtered sales with pagination
     */
    public function getFilteredSales(array $filters, $perPage = 10);

    /**
     * Get all filtered sales without pagination (for summary)
     */
    public function getAllFilteredSales(array $filters);

    /**
     * Get top products by quantity
     */
    public function getTopProductsByFilter(array $filters, $limit = 5);

    /**
     * Get filtered detail penjualan (for pemilik laporan)
     */
    public function getFilteredDetailPenjualan(array $filters, $perPage = 10);

    /**
     * Get all filtered detail penjualan (for pemilik summary)
     */
    public function getAllFilteredDetailPenjualan(array $filters);
}
