<?php

namespace App\Repositories\Eloquent;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Repositories\Contracts\DashboardRepository as DashboardRepositoryContract;
use Carbon\Carbon;

class DashboardRepository implements DashboardRepositoryContract
{
    public function getTotalProducts()
    {
        return Produk::count();
    }

    public function getTotalSales()
    {
        return Penjualan::sum('total_belanja');
    }

    public function getSalesByDateRange($startDate, $endDate)
    {
        return Penjualan::whereBetween('tanggal_penjualan', [$startDate, $endDate])
            ->sum('total_belanja');
    }

    public function getTransactionCountByDateRange($startDate, $endDate)
    {
        return Penjualan::whereBetween('tanggal_penjualan', [$startDate, $endDate])
            ->count();
    }
}
