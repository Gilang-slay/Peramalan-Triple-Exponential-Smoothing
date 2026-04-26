<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    protected $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function index(Request $request)
    {
        $filters = [
            'tanggal_awal' => $request->filled('tanggal_awal') ? $request->tanggal_awal : null,
            'tanggal_akhir' => $request->filled('tanggal_akhir') ? $request->tanggal_akhir : null,
            'id_produk' => $request->filled('id_produk') ? $request->id_produk : null,
            'per_page' => $request->get('per_page', 10),
        ];

        $data = $this->laporanService->getReport($filters);

        return view('laporan.index', $data);
    }

    public function export(Request $request)
    {
        $filters = [
            'tanggal_awal' => $request->filled('tanggal_awal') ? $request->tanggal_awal : null,
            'tanggal_akhir' => $request->filled('tanggal_akhir') ? $request->tanggal_akhir : null,
            'id_produk' => $request->filled('id_produk') ? $request->id_produk : null,
        ];

        $data = $this->laporanService->getReport($filters);
        $penjualan = $data['penjualan']->items(); // Get items from paginated result

        $fileName = 'Laporan_Penjualan_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName"
        );

        $callback = function () use ($penjualan) {
            $file = fopen('php://output', 'w');

            fputcsv($file, array('No Penjualan', 'Tanggal', 'Produk', 'Jumlah', 'Harga Satuan', 'Subtotal', 'Total Belanja'));

            foreach ($penjualan as $p) {
                foreach ($p->detailPenjualan as $detail) {
                    fputcsv($file, array(
                        $p->no_penjualan,
                        $p->tanggal_penjualan->format('d-m-Y'),
                        $detail->produk->nama_produk,
                        $detail->jumlah,
                        $detail->harga_satuan,
                        $detail->subtotal,
                        $p->total_belanja
                    ));
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function laporanPemilik(Request $request)
    {
        $filters = [
            'tanggal_awal' => $request->filled('tanggal_awal') ? $request->tanggal_awal : null,
            'tanggal_akhir' => $request->filled('tanggal_akhir') ? $request->tanggal_akhir : null,
            'id_produk' => $request->filled('id_produk') ? $request->id_produk : null,
            'per_page' => $request->get('per_page', 10),
        ];

        $data = $this->laporanService->getPemilikReport($filters);

        return view('laporan.pemilik', $data);
    }

    public function exportPemilik(Request $request)
    {
        $filters = [
            'tanggal_awal' => $request->filled('tanggal_awal') ? $request->tanggal_awal : null,
            'tanggal_akhir' => $request->filled('tanggal_akhir') ? $request->tanggal_akhir : null,
            'id_produk' => $request->filled('id_produk') ? $request->id_produk : null,
        ];

        $data = $this->laporanService->getPemilikReport($filters);
        $details = $data['penjualan']->items(); // Get items from paginated result

        $fileName = 'Laporan_Penjualan_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName"
        );

        $callback = function () use ($details) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, array('No Penjualan', 'Tanggal', 'Produk', 'Jumlah', 'Harga Satuan', 'Subtotal', 'Total Belanja'));

            foreach ($details as $detail) {
                fputcsv($file, array(
                    $detail->penjualan->no_penjualan,
                    $detail->penjualan->tanggal_penjualan->format('d-m-Y'),
                    $detail->produk->nama_produk,
                    $detail->jumlah,
                    $detail->harga_satuan,
                    $detail->subtotal,
                    $detail->penjualan->total_belanja
                ));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        try {
            $filters = [
                'tanggal_awal' => $request->filled('tanggal_awal') ? $request->tanggal_awal : null,
                'tanggal_akhir' => $request->filled('tanggal_akhir') ? $request->tanggal_akhir : null,
                'id_produk' => $request->filled('id_produk') ? $request->id_produk : null,
            ];

            $data = $this->laporanService->getReport($filters);

            if ($data['penjualan']->count() === 0) {
                return redirect()->back()->with('error', 'Tidak ada data untuk di-export');
            }

            $pdf = \PDF::loadView('laporan.pdf', [
                'data' => $data,
                'filters' => $filters,
            ]);

            $filename = 'Laporan_Penjualan_' . date('Y-m-d_H-i-s') . '.pdf';
            return $pdf->download($filename);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error saat export PDF: ' . $e->getMessage());
        }
    }

    public function exportPemilikPdf(Request $request)
    {
        try {
            $filters = [
                'tanggal_awal' => $request->filled('tanggal_awal') ? $request->tanggal_awal : null,
                'tanggal_akhir' => $request->filled('tanggal_akhir') ? $request->tanggal_akhir : null,
                'id_produk' => $request->filled('id_produk') ? $request->id_produk : null,
            ];

            $data = $this->laporanService->getPemilikReport($filters);

            if ($data['penjualan']->count() === 0) {
                return redirect()->back()->with('error', 'Tidak ada data untuk di-export');
            }

            $pdf = \PDF::loadView('laporan.pemilik-pdf', [
                'data' => $data,
                'filters' => $filters,
            ]);

            $filename = 'Laporan_Penjualan_' . date('Y-m-d_H-i-s') . '.pdf';
            return $pdf->download($filename);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error saat export PDF: ' . $e->getMessage());
        }
    }
}
