<?php

namespace App\Services;

use App\Repositories\Contracts\LaporanRepository;
use App\Models\Produk;

class LaporanService
{
    protected $laporanRepository;

    public function __construct(LaporanRepository $laporanRepository)
    {
        $this->laporanRepository = $laporanRepository;
    }

    /**
     * Get sales report with summary
     */
    public function getReport(array $filters)
    {
        $perPage = $filters['per_page'] ?? 10;

        $penjualan = $this->laporanRepository->getFilteredSales($filters, $perPage);
        $penjualanAll = $this->laporanRepository->getAllFilteredSales($filters);

        $summary = $this->calculateSalesStats($penjualanAll);

        return [
            'penjualan' => $penjualan,
            'produk' => Produk::all(),
            'total_penjualan' => $summary['total'],
            'jumlah_transaksi' => $summary['count'],
            'rata_rata_penjualan' => $summary['average'],
            'topProducts' => $this->laporanRepository->getTopProductsByFilter($filters),
        ];
    }

    /**
     * Get pemilik report with summary
     */
    public function getPemilikReport(array $filters)
    {
        $perPage = $filters['per_page'] ?? 10;

        $penjualan = $this->laporanRepository->getFilteredDetailPenjualan($filters, $perPage);
        $detailAll = $this->laporanRepository->getAllFilteredDetailPenjualan($filters);

        $summary = $this->calculateDetailStats($detailAll);

        $topProducts = $detailAll
            ->groupBy('id_produk')
            ->map(function ($items) {
                return (object) [
                    'nama_produk' => $items->first()->produk->nama_produk,
                    'total_jumlah' => $items->sum('jumlah'),
                ];
            })
            ->sortByDesc('total_jumlah')
            ->take(5)
            ->values();

        return [
            'penjualan' => $penjualan,
            'produk' => Produk::all(),
            'total_penjualan' => $summary['total'],
            'jumlah_transaksi' => $summary['count'],
            'rata_rata_penjualan' => $summary['average'],
            'topProducts' => $topProducts,
        ];
    }

    /**
     * Calculate summary stats for penjualan
     */
    private function calculateSalesStats($penjualanAll)
    {
        $total = $penjualanAll->sum('total_belanja');
        $count = $penjualanAll->count();
        $average = $count > 0 ? $total / $count : 0;

        return [
            'total' => $total,
            'count' => $count,
            'average' => $average,
        ];
    }

    /**
     * Calculate summary stats for detail penjualan
     */
    private function calculateDetailStats($detailAll)
    {
        $total = $detailAll->sum('subtotal');
        $count = $detailAll->count();
        $average = $count > 0 ? $total / $count : 0;

        return [
            'total' => $total,
            'count' => $count,
            'average' => $average,
        ];
    }
}
