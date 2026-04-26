<?php

namespace App\Repositories\Eloquent;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Repositories\Contracts\PenjualanRepository as PenjualanRepositoryContract;
use Illuminate\Support\Facades\DB;

class PenjualanRepository implements PenjualanRepositoryContract
{
    public function getAll()
    {
        return Penjualan::all();
    }

    public function getPaginated($search = null, $perPage = 20)
    {
        $query = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->join('produk as prod', 'dp.id_produk', '=', 'prod.id')
            ->select(
                DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') as bulan"),
                'prod.id as produk_id',
                'prod.nama_produk',
                'prod.warna',
                DB::raw("SUM(dp.jumlah) as total_jumlah"),
                DB::raw("SUM(dp.subtotal) as total_belanja")
            );

        // Apply search filter - more flexible date matching
        if ($search) {
            $bulanMap = [
                'januari' => '01',
                'february' => '02',
                'maret' => '03',
                'april' => '04',
                'mei' => '05',
                'juni' => '06',
                'juli' => '07',
                'agustus' => '08',
                'september' => '09',
                'oktober' => '10',
                'november' => '11',
                'desember' => '12',
                'january' => '01',
                'march' => '03',
                'may' => '05',
                'june' => '06',
                'july' => '07',
                'august' => '08',
                'october' => '10',
                'december' => '12'
            ];

            $searchLower = strtolower($search);
            $bulanNum = $bulanMap[$searchLower] ?? null;

            $query->where(function ($q) use ($search, $bulanNum) {
                $q->where('prod.nama_produk', 'like', "%{$search}%")
                    ->orWhere('prod.warna', 'like', "%{$search}%")
                    ->orWhere(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%M %Y')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m')"), 'like', "%{$search}%")
                    ->orWhere(DB::raw("YEAR(p.tanggal_penjualan)"), 'like', "%{$search}%");

                if ($bulanNum) {
                    $q->orWhere(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%m')"), $bulanNum);
                }
            });
        }

        $allSales = $query
            ->groupBy(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m')"), 'prod.id')
            ->orderByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') DESC, prod.nama_produk ASC")
            ->get();

        $formattedData = $allSales->map(function ($item) {
            return (object) [
                'tanggal_penjualan' => $item->bulan . '-01',
                'nama_produk' => $item->nama_produk,
                'warna' => $item->warna,
                'produk_id' => $item->produk_id,
                'total_jumlah' => $item->total_jumlah,
                'total_belanja' => $item->total_belanja,
            ];
        });

        return new \Illuminate\Pagination\LengthAwarePaginator(
            $formattedData->forPage(request()->get('page', 1), $perPage),
            $formattedData->count(),
            $perPage,
            request()->get('page', 1),
            [
                'path' => url('penjualan'),
                'query' => request()->query(),
            ]
        );
    }

    public function findById($id)
    {
        return Penjualan::with('detailPenjualan.produk')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Penjualan::create($data);
    }

    public function update($id, array $data)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->update($data);
        return $penjualan;
    }

    public function delete($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        return $penjualan->delete();
    }

    public function deleteAll()
    {
        return Penjualan::query()->delete();
    }

    public function getAggregatedSales()
    {
        return DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->join('produk as prod', 'dp.id_produk', '=', 'prod.id')
            ->select(
                DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') as bulan"),
                'prod.id as produk_id',
                'prod.nama_produk',
                'prod.warna',
                DB::raw("SUM(dp.jumlah) as total_jumlah"),
                DB::raw("SUM(dp.subtotal) as total_belanja")
            )
            ->groupBy(DB::raw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m')"), 'prod.id')
            ->orderByRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') DESC, prod.nama_produk ASC")
            ->get();
    }

    public function getDetailByPenjualanId($penjualanId)
    {
        return DetailPenjualan::with('produk')->where('id_penjualan', $penjualanId)->get();
    }

    public function createDetail(array $data)
    {
        return DetailPenjualan::create($data);
    }

    public function updateDetail($detailId, array $data)
    {
        $detail = DetailPenjualan::findOrFail($detailId);
        $detail->update($data);
        return $detail;
    }

    public function deleteDetail($detailId)
    {
        $detail = DetailPenjualan::findOrFail($detailId);
        return $detail->delete();
    }

    public function findDetailById($detailId)
    {
        return DetailPenjualan::with('penjualan', 'produk')->findOrFail($detailId);
    }

    public function getAllDetails()
    {
        return DetailPenjualan::with('penjualan', 'produk')->get();
    }

    public function generateNoPenjualan()
    {
        $lastPenjualan = Penjualan::orderByRaw("CAST(SUBSTRING(no_penjualan, 2) AS UNSIGNED) DESC")->first();

        if ($lastPenjualan) {
            $lastNumber = (int) substr($lastPenjualan->no_penjualan, 1);
            $counter = $lastNumber + 1;
        } else {
            $counter = 1;
        }

        do {
            $noPenjualan = 'P' . str_pad($counter, 3, '0', STR_PAD_LEFT);
            $exists = Penjualan::where('no_penjualan', $noPenjualan)->exists();
            if (!$exists) {
                return $noPenjualan;
            }
            $counter++;
        } while ($counter <= 99999);

        throw new \Exception('Tidak dapat generate nomor penjualan yang unik');
    }

    public function syncAllPrices()
    {
        $allPenjualan = Penjualan::with('detailPenjualan')->get();
        $syncCount = 0;
        $updatedCount = 0;

        foreach ($allPenjualan as $penjualan) {
            $newTotal = 0;
            $hasPriceChange = false;

            foreach ($penjualan->detailPenjualan as $detail) {
                $syncCount++;
                $oldPrice = $detail->harga_satuan;

                $produk = Produk::find($detail->id_produk);
                if ($produk) {
                    $newSubtotal = $detail->jumlah * $produk->harga;

                    if ($oldPrice != $produk->harga) {
                        $hasPriceChange = true;
                        $updatedCount++;
                    }

                    $detail->update([
                        'harga_satuan' => $produk->harga,
                        'subtotal' => $newSubtotal,
                    ]);
                }

                $newTotal += $detail->subtotal;
            }

            if ($hasPriceChange) {
                $penjualan->update([
                    'total_belanja' => $newTotal,
                ]);
            }
        }

        return [
            'syncCount' => $syncCount,
            'updatedCount' => $updatedCount,
        ];
    }
}
