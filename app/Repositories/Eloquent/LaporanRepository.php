<?php

namespace App\Repositories\Eloquent;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Repositories\Contracts\LaporanRepository as LaporanRepositoryContract;
use Illuminate\Support\Facades\DB;

class LaporanRepository implements LaporanRepositoryContract
{
    /**
     * Get filtered sales with pagination
     */
    public function getFilteredSales(array $filters, $perPage = 10)
    {
        $query = Penjualan::with('detailPenjualan.produk');

        if (!empty($filters['tanggal_awal'])) {
            $query->whereDate('tanggal_penjualan', '>=', $filters['tanggal_awal']);
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query->whereDate('tanggal_penjualan', '<=', $filters['tanggal_akhir']);
        }

        if (!empty($filters['id_produk'])) {
            $query->whereHas('detailPenjualan', function ($q) use ($filters) {
                $q->where('id_produk', $filters['id_produk']);
            });
        }

        return $query->orderBy('tanggal_penjualan', 'desc')->paginate($perPage);
    }

    /**
     * Get all filtered sales without pagination
     */
    public function getAllFilteredSales(array $filters)
    {
        $query = Penjualan::with('detailPenjualan.produk');

        if (!empty($filters['tanggal_awal'])) {
            $query->whereDate('tanggal_penjualan', '>=', $filters['tanggal_awal']);
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query->whereDate('tanggal_penjualan', '<=', $filters['tanggal_akhir']);
        }

        if (!empty($filters['id_produk'])) {
            $query->whereHas('detailPenjualan', function ($q) use ($filters) {
                $q->where('id_produk', $filters['id_produk']);
            });
        }

        return $query->orderBy('tanggal_penjualan', 'desc')->get();
    }

    /**
     * Get top products by quantity
     */
    public function getTopProductsByFilter(array $filters, $limit = 5)
    {
        $query = DB::table('detail_penjualan')
            ->join('produk', 'detail_penjualan.id_produk', '=', 'produk.id')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id');

        if (!empty($filters['tanggal_awal'])) {
            $query->whereDate('penjualan.tanggal_penjualan', '>=', $filters['tanggal_awal']);
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query->whereDate('penjualan.tanggal_penjualan', '<=', $filters['tanggal_akhir']);
        }

        return $query
            ->select('produk.nama_produk', DB::raw('SUM(detail_penjualan.jumlah) as total_jumlah'))
            ->groupBy('produk.id', 'produk.nama_produk')
            ->orderBy('total_jumlah', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get filtered detail penjualan with pagination
     */
    public function getFilteredDetailPenjualan(array $filters, $perPage = 10)
    {
        $query = DetailPenjualan::with('penjualan', 'produk');

        if (!empty($filters['tanggal_awal'])) {
            $query->whereHas('penjualan', function ($q) use ($filters) {
                $q->whereDate('tanggal_penjualan', '>=', $filters['tanggal_awal']);
            });
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query->whereHas('penjualan', function ($q) use ($filters) {
                $q->whereDate('tanggal_penjualan', '<=', $filters['tanggal_akhir']);
            });
        }

        if (!empty($filters['id_produk'])) {
            $query->where('id_produk', $filters['id_produk']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get all filtered detail penjualan
     */
    public function getAllFilteredDetailPenjualan(array $filters)
    {
        $query = DetailPenjualan::with('penjualan', 'produk');

        if (!empty($filters['tanggal_awal'])) {
            $query->whereHas('penjualan', function ($q) use ($filters) {
                $q->whereDate('tanggal_penjualan', '>=', $filters['tanggal_awal']);
            });
        }

        if (!empty($filters['tanggal_akhir'])) {
            $query->whereHas('penjualan', function ($q) use ($filters) {
                $q->whereDate('tanggal_penjualan', '<=', $filters['tanggal_akhir']);
            });
        }

        if (!empty($filters['id_produk'])) {
            $query->where('id_produk', $filters['id_produk']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
