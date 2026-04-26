<?php

namespace App\Repositories\Contracts;

interface ProdukRepository
{
    /**
     * Get all produk
     */
    public function getAll();

    /**
     * Find produk by ID
     */
    public function findById($id);

    /**
     * Create new produk
     */
    public function create(array $data);

    /**
     * Update produk
     */
    public function update($id, array $data);

    /**
     * Delete produk
     */
    public function delete($id);

    /**
     * Delete all produk
     */
    public function deleteAll();
}
