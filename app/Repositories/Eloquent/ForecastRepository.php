<?php

namespace App\Repositories\Eloquent;

use App\Models\Produk;
use App\Models\ForecastResult;
use App\Repositories\Contracts\ForecastRepository as ForecastRepositoryContract;
use Illuminate\Support\Facades\DB;

class ForecastRepository implements ForecastRepositoryContract
{
    public function getAllProducts()
    {
        return Produk::all();
    }

    public function getMonthlyTotalSales($startDate, $endDate)
    {
        $sales = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.harga_satuan * dp.jumlah) as total")
            ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
            ->orderBy('month')
            ->get();

        $dates = [];
        $values = [];

        foreach ($sales as $sale) {
            $dates[] = $sale->month;
            $values[] = (float) $sale->total;
        }

        return ['dates' => $dates, 'values' => $values];
    }

    public function getMonthlyTotalQuantity($startDate, $endDate)
    {
        $sales = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.jumlah) as total")
            ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
            ->orderBy('month')
            ->get();

        $dates = [];
        $values = [];

        foreach ($sales as $sale) {
            $dates[] = $sale->month;
            $values[] = (float) $sale->total;
        }

        return ['dates' => $dates, 'values' => $values];
    }

    public function getMonthlySalesByProduct($productId, $startDate, $endDate)
    {
        $sales = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->where('dp.id_produk', $productId)
            ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.harga_satuan * dp.jumlah) as total")
            ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
            ->orderBy('month')
            ->get();

        $dates = [];
        $values = [];

        foreach ($sales as $sale) {
            $dates[] = $sale->month;
            $values[] = (float) $sale->total;
        }

        return ['dates' => $dates, 'values' => $values];
    }

    public function getMonthlyQuantityByProduct($productId, $startDate, $endDate)
    {
        $sales = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->where('dp.id_produk', $productId)
            ->whereRaw("DATE(p.tanggal_penjualan) BETWEEN ? AND ?", [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01') as month, SUM(dp.jumlah) as total")
            ->groupByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m-01')")
            ->orderBy('month')
            ->get();

        $dates = [];
        $values = [];

        foreach ($sales as $sale) {
            $dates[] = $sale->month;
            $values[] = (float) $sale->total;
        }

        return ['dates' => $dates, 'values' => $values];
    }

    public function createForecastResult(array $data)
    {
        return ForecastResult::create($data);
    }

    public function getLatestForecastResult()
    {
        return ForecastResult::latest('forecast_timestamp')->first();
    }

    public function getFilteredForecastResults(array $filters, $perPage = 1, $page = 1)
    {
        $query = ForecastResult::query();

        // Filter by date range (forecast_timestamp)
        if (!empty($filters['tanggal_mulai'])) {
            $query->whereDate('forecast_timestamp', '>=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $query->whereDate('forecast_timestamp', '<=', $filters['tanggal_selesai']);
        }

        // Filter by product
        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }

        return $query->orderBy('forecast_timestamp', 'desc')->paginate($perPage, ['*'], 'page', $page);
    }

    public function getFilteredForecastAllResults(array $filters)
    {
        $query = ForecastResult::query();

        // Filter by date range (forecast_timestamp)
        if (!empty($filters['tanggal_mulai'])) {
            $query->whereDate('forecast_timestamp', '>=', $filters['tanggal_mulai']);
        }
        if (!empty($filters['tanggal_selesai'])) {
            $query->whereDate('forecast_timestamp', '<=', $filters['tanggal_selesai']);
        }

        // Filter by product
        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }

        return $query->orderBy('forecast_timestamp', 'desc')->get();
    }

    /**
     * Get the earliest date from historical penjualan data
     */
    public function getEarliestHistoricalDate()
    {
        $earliest = DB::table('penjualan')
            ->orderBy('tanggal_penjualan', 'asc')
            ->first(['tanggal_penjualan']);

        if ($earliest) {
            return $earliest->tanggal_penjualan;
        }

        return null;
    }
}
