<?php

namespace App\Services;

use App\Repositories\Contracts\ProdukRepository;

class ProdukService
{
    protected $produkRepository;

    public function __construct(ProdukRepository $produkRepository)
    {
        $this->produkRepository = $produkRepository;
    }

    /**
     * Get all products
     */
    public function getAllProduk()
    {
        return $this->produkRepository->getAll();
    }

    /**
     * Get paginated products with search
     */
    public function getPaginatedProduk($search = null)
    {
        return $this->produkRepository->getPaginated($search);
    }

    /**
     * Get product by ID
     */
    public function getProdukById($id)
    {
        return $this->produkRepository->findById($id);
    }

    /**
     * Create new product
     */
    public function createProduk(array $data)
    {
        return $this->produkRepository->create($data);
    }

    /**
     * Update product
     */
    public function updateProduk($id, array $data)
    {
        return $this->produkRepository->update($id, $data);
    }

    /**
     * Delete product
     */
    public function deleteProduk($id)
    {
        return $this->produkRepository->delete($id);
    }

    /**
     * Delete all products
     */
    public function deleteAllProduk()
    {
        return $this->produkRepository->deleteAll();
    }
}
