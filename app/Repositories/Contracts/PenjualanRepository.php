<?php

namespace App\Repositories\Contracts;

interface PenjualanRepository
{
    /**
     * Get all penjualan
     */
    public function getAll();

    /**
     * Get paginated penjualan
     */
    public function getPaginated($perPage = 20);

    /**
     * Find penjualan by ID with relations
     */
    public function findById($id);

    /**
     * Create new penjualan
     */
    public function create(array $data);

    /**
     * Update penjualan
     */
    public function update($id, array $data);

    /**
     * Delete penjualan
     */
    public function delete($id);

    /**
     * Delete all penjualan
     */
    public function deleteAll();

    /**
     * Get aggregated sales (grouped by month and product)
     */
    public function getAggregatedSales();

    /**
     * Get detail penjualan by penjualan ID
     */
    public function getDetailByPenjualanId($penjualanId);

    /**
     * Create detail penjualan
     */
    public function createDetail(array $data);

    /**
     * Update detail penjualan
     */
    public function updateDetail($detailId, array $data);

    /**
     * Delete detail penjualan
     */
    public function deleteDetail($detailId);

    /**
     * Generate unique penjualan number
     */
    public function generateNoPenjualan();

    /**
     * Get detail penjualan by ID
     */
    public function findDetailById($detailId);

    /**
     * Get all details with relationships
     */
    public function getAllDetails();

    /**
     * Update prices for all details
     */
    public function syncAllPrices();
}
