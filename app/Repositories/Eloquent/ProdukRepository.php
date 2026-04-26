<?php

namespace App\Repositories\Eloquent;

use App\Models\Produk;
use App\Repositories\Contracts\ProdukRepository as ProdukRepositoryContract;

class ProdukRepository implements ProdukRepositoryContract
{
    protected $model;

    public function __construct(Produk $model)
    {
        $this->model = $model;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function getPaginated($search = null, $perPage = 20)
    {
        $query = $this->model->query();

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('warna', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function findById($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $produk = $this->findById($id);
        $produk->update($data);
        return $produk;
    }

    public function delete($id)
    {
        $produk = $this->findById($id);
        return $produk->delete();
    }

    public function deleteAll()
    {
        return $this->model->query()->delete();
    }
}
