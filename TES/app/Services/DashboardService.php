<?php

namespace App\Services;

use App\Repositories\Contracts\DashboardRepository;
use Carbon\Carbon;

class DashboardService
{
    protected $dashboardRepository;

    public function __construct(DashboardRepository $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    /**
     * Get all dashboard metrics
     */
    public function getDashboardMetrics()
    {
        $bulan_ini = Carbon::now()->startOfMonth();
        $akhir_bulan = Carbon::now()->endOfMonth();

        return [
            'jumlah_produk' => $this->dashboardRepository->getTotalProducts(),
            'penjualan_bulan_ini' => $this->dashboardRepository->getSalesByDateRange($bulan_ini, $akhir_bulan),
            'total_penjualan' => $this->dashboardRepository->getTotalSales(),
            'transaksi_bulan_ini' => $this->dashboardRepository->getTransactionCountByDateRange($bulan_ini, $akhir_bulan),
        ];
    }
}
