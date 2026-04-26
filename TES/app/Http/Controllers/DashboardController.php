<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $metrics = $this->dashboardService->getDashboardMetrics();

        return view('dashboard', [
            'jumlah_produk' => $metrics['jumlah_produk'],
            'penjualan_bulan_ini' => $metrics['penjualan_bulan_ini'],
            'total_penjualan' => $metrics['total_penjualan'],
            'transaksi_bulan_ini' => $metrics['transaksi_bulan_ini'],
        ]);
    }
}
