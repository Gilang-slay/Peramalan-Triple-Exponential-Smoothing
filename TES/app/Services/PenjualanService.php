<?php

namespace App\Services;

use App\Repositories\Contracts\PenjualanRepository;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Support\Facades\DB;

class PenjualanService
{
    protected $penjualanRepository;

    public function __construct(PenjualanRepository $penjualanRepository)
    {
        $this->penjualanRepository = $penjualanRepository;
    }

    /**
     * Get all penjualan paginated with optional search
     */
    public function getAllPenjualan($search = null)
    {
        return $this->penjualanRepository->getPaginated($search);
    }

    /**
     * Get penjualan by ID
     */
    public function getPenjualanById($id)
    {
        return $this->penjualanRepository->findById($id);
    }

    /**
     * Create sale with stock validation and transaction
     */
    public function createSale($noPenjualan, $tanggalPenjualan, $details)
    {
        DB::beginTransaction();

        try {
            // Validate stock for all products
            foreach ($details as $detail) {
                $produk = Produk::find($detail['id_produk']);
                if (!$produk) {
                    throw new \Exception("Produk tidak ditemukan");
                }

                if ($produk->stok < $detail['jumlah']) {
                    throw new \Exception("Stok '{$produk->nama_produk}' tidak cukup! Stok tersedia: {$produk->stok}, diminta: {$detail['jumlah']}");
                }
            }

            // Calculate total
            $total_belanja = 0;
            foreach ($details as $detail) {
                $total_belanja += $detail['jumlah'] * $detail['harga_satuan'];
            }

            // Create penjualan
            $penjualan = $this->penjualanRepository->create([
                'no_penjualan' => $noPenjualan,
                'tanggal_penjualan' => $tanggalPenjualan,
                'total_belanja' => $total_belanja,
            ]);

            // Create details and update stock
            foreach ($details as $detail) {
                $subtotal = $detail['jumlah'] * $detail['harga_satuan'];
                $this->penjualanRepository->createDetail([
                    'id_penjualan' => $penjualan->id,
                    'id_produk' => $detail['id_produk'],
                    'jumlah' => $detail['jumlah'],
                    'harga_satuan' => $detail['harga_satuan'],
                    'subtotal' => $subtotal,
                ]);

                // Update stok
                $produk = Produk::find($detail['id_produk']);
                $produk->stok -= $detail['jumlah'];
                $produk->save();
            }

            DB::commit();

            return $penjualan;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Update sale with stock restoration
     */
    public function updateSale($id, $tanggalPenjualan, $details)
    {
        $penjualan = $this->penjualanRepository->findById($id);

        DB::beginTransaction();

        try {
            // Calculate available stock by restoring old quantities
            $stokAvailable = [];

            foreach ($details as $detail) {
                $produk = Produk::find($detail['id_produk']);
                if (!$produk) {
                    throw new \Exception("Produk tidak ditemukan");
                }

                if (!isset($stokAvailable[$produk->id])) {
                    $stokAvailable[$produk->id] = $produk->stok;

                    // Restore stok from old transaction
                    foreach ($penjualan->detailPenjualan as $oldDetail) {
                        if ($oldDetail->id_produk == $produk->id) {
                            $stokAvailable[$produk->id] += $oldDetail->jumlah;
                        }
                    }
                }

                // Deduct new quantity
                $stokAvailable[$produk->id] -= $detail['jumlah'];

                // Check if stock is sufficient
                if ($stokAvailable[$produk->id] < 0) {
                    throw new \Exception("Stok '{$produk->nama_produk}' tidak cukup!");
                }
            }

            // Restore previous stock
            foreach ($penjualan->detailPenjualan as $oldDetail) {
                $produk = Produk::find($oldDetail->id_produk);
                $produk->stok += $oldDetail->jumlah;
                $produk->save();
            }

            // Delete old details
            DetailPenjualan::where('id_penjualan', $id)->delete();

            // Calculate new total
            $total_belanja = 0;
            foreach ($details as $detail) {
                $total_belanja += $detail['jumlah'] * $detail['harga_satuan'];
            }

            // Update penjualan
            $this->penjualanRepository->update($id, [
                'tanggal_penjualan' => $tanggalPenjualan,
                'total_belanja' => $total_belanja,
            ]);

            // Create new details and update stock
            foreach ($details as $detail) {
                $subtotal = $detail['jumlah'] * $detail['harga_satuan'];
                $this->penjualanRepository->createDetail([
                    'id_penjualan' => $penjualan->id,
                    'id_produk' => $detail['id_produk'],
                    'jumlah' => $detail['jumlah'],
                    'harga_satuan' => $detail['harga_satuan'],
                    'subtotal' => $subtotal,
                ]);

                $produk = Produk::find($detail['id_produk']);
                $produk->stok -= $detail['jumlah'];
                $produk->save();
            }

            DB::commit();

            return $this->penjualanRepository->findById($id);

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Delete sale and restore stock
     */
    public function deleteSale($id)
    {
        $penjualan = $this->penjualanRepository->findById($id);

        DB::beginTransaction();

        try {
            // Restore stock
            foreach ($penjualan->detailPenjualan as $detail) {
                $produk = Produk::find($detail->id_produk);
                if ($produk) {
                    $produk->stok += $detail->jumlah;
                    $produk->save();
                }
            }

            $this->penjualanRepository->delete($id);
            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Delete all penjualan and restore all stocks
     */
    public function deleteAllSales()
    {
        DB::beginTransaction();

        try {
            $allPenjualan = Penjualan::with('detailPenjualan')->get();

            foreach ($allPenjualan as $penjualan) {
                foreach ($penjualan->detailPenjualan as $detail) {
                    $produk = Produk::find($detail->id_produk);
                    if ($produk) {
                        $produk->stok += $detail->jumlah;
                        $produk->save();
                    }
                }
            }

            Penjualan::query()->delete();
            DetailPenjualan::query()->delete();

            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Update detail with stock management
     */
    public function updateDetail($detailId, $newJumlah, $newHargaSatuan)
    {
        $detail = $this->penjualanRepository->findDetailById($detailId);
        $oldJumlah = $detail->jumlah;

        try {
            // Validate if new quantity differs
            if ($newJumlah != $oldJumlah) {
                $produk = Produk::find($detail->id_produk);
                $selisih = $newJumlah - $oldJumlah;

                // If difference is positive, need more stock
                if ($selisih > 0 && $produk->stok < $selisih) {
                    throw new \Exception("Stok '{$produk->nama_produk}' tidak cukup! Stok tersedia: {$produk->stok}");
                }

                // Update stock
                $produk->stok -= $selisih;
                $produk->save();
            }

            // Update detail
            $newSubtotal = $newJumlah * $newHargaSatuan;
            $detail = $this->penjualanRepository->updateDetail($detailId, [
                'jumlah' => $newJumlah,
                'harga_satuan' => $newHargaSatuan,
                'subtotal' => $newSubtotal,
            ]);

            // Update penjualan total
            $penjualan = $detail->penjualan;
            $totalBelanja = DB::table('detail_penjualan')
                ->where('id_penjualan', $penjualan->id)
                ->sum('subtotal');

            $this->penjualanRepository->update($penjualan->id, [
                'total_belanja' => $totalBelanja,
            ]);

            return $detail;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Delete detail and restore stock
     */
    public function deleteDetail($detailId)
    {
        $detail = $this->penjualanRepository->findDetailById($detailId);
        $penjualanId = $detail->id_penjualan;

        // Restore stock
        $produk = Produk::find($detail->id_produk);
        if ($produk) {
            $produk->stok += $detail->jumlah;
            $produk->save();
        }

        $this->penjualanRepository->deleteDetail($detailId);

        // Update penjualan total
        $totalBelanja = DB::table('detail_penjualan')
            ->where('id_penjualan', $penjualanId)
            ->sum('subtotal');

        $penjualan = \App\Models\Penjualan::find($penjualanId);
        if ($penjualan) {
            if ($totalBelanja == 0) {
                $penjualan->delete();
            } else {
                $this->penjualanRepository->update($penjualanId, [
                    'total_belanja' => $totalBelanja,
                ]);
            }
        }

        return true;
    }

    /**
     * Sync prices for all sales
     */
    public function syncPrices()
    {
        return $this->penjualanRepository->syncAllPrices();
    }

    /**
     * Generate unique penjualan number
     */
    public function generateNoPenjualan()
    {
        return $this->penjualanRepository->generateNoPenjualan();
    }

    /**
     * Get aggregated sales data
     */
    public function getAggregatedSales()
    {
        return $this->penjualanRepository->getAggregatedSales();
    }
}
