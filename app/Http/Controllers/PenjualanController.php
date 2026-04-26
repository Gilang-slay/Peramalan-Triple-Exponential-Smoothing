<?php

namespace App\Http\Controllers;

use App\Services\PenjualanService;
use App\Services\ImportPenjualanService;
use App\Models\Produk;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PenjualanController extends Controller
{
    protected $penjualanService;
    protected $importPenjualanService;

    public function __construct(PenjualanService $penjualanService, ImportPenjualanService $importPenjualanService)
    {
        $this->penjualanService = $penjualanService;
        $this->importPenjualanService = $importPenjualanService;
    }

    public function index()
    {
        $search = request('search');
        $query = $this->penjualanService->getAllPenjualan($search);
        return view('penjualan.index', ['query' => $query]);
    }

    public function create()
    {
        $produk = Produk::all();
        $no_penjualan = $this->penjualanService->generateNoPenjualan();
        return view('penjualan.create', compact('produk', 'no_penjualan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_penjualan' => 'required|unique:penjualan',
            'tanggal_penjualan' => 'required|date',
            'detail_penjualan' => 'required|array|min:1',
            'detail_penjualan.*.id_produk' => 'required|exists:produk,id',
            'detail_penjualan.*.jumlah' => 'required|integer|min:1',
            'detail_penjualan.*.harga_satuan' => 'required|numeric|min:0',
        ]);

        try {
            $this->penjualanService->createSale(
                $request->no_penjualan,
                $request->tanggal_penjualan,
                $request->detail_penjualan
            );

            Alert::success('Berhasil!!', 'Penjualan berhasil ditambahkan');
            return redirect('penjualan');
        } catch (\Exception $e) {
            Alert::error('Error', 'Gagal menambahkan penjualan: ' . $e->getMessage());
            return back()->withInput();
        }
    }

    public function show($id)
    {
        $penjualan = $this->penjualanService->getPenjualanById($id);
        return view('penjualan.show', compact('penjualan'));
    }

    public function edit($id)
    {
        $penjualan = $this->penjualanService->getPenjualanById($id);
        $produk = Produk::all();
        return view('penjualan.edit', compact('penjualan', 'produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_penjualan' => 'required|date',
            'detail_penjualan' => 'required|array|min:1',
            'detail_penjualan.*.id_produk' => 'required|exists:produk,id',
            'detail_penjualan.*.jumlah' => 'required|integer|min:1',
            'detail_penjualan.*.harga_satuan' => 'required|numeric|min:0',
        ]);

        try {
            $this->penjualanService->updateSale($id, $request->tanggal_penjualan, $request->detail_penjualan);
            return redirect('penjualan')->with('success', 'Penjualan berhasil diubah');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengubah penjualan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->penjualanService->deleteSale($id);
            return redirect('penjualan')->with('success', 'Penjualan berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus penjualan: ' . $e->getMessage());
        }
    }

    public function deleteAll()
    {
        try {
            $this->penjualanService->deleteAllSales();
            return redirect()->route('penjualan.index')
                ->with('success', 'Semua data penjualan berhasil dihapus dan stok produk telah dikembalikan');
        } catch (\Exception $e) {
            return redirect()->route('penjualan.index')
                ->with('error', 'Gagal menghapus semua penjualan: ' . $e->getMessage());
        }
    }

    public function showImport()
    {
        return view('penjualan.import');
    }

    public function downloadTemplate()
    {
        $fileName = 'penjualan_template.csv';
        $headers = ['No', 'Tanggal', 'Nama Produk', 'Warna', 'Jumlah', 'Harga Satuan'];

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        fputcsv($handle, [1, date('Y-m-d'), 'Produk A', 'Putih', 2, 50000]);
        fputcsv($handle, [2, date('Y-m-d'), 'Produk B', 'Biru', 1, 100000]);

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ]);
    }

    public function uploadPreview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:5120',
        ]);

        try {
            $file = $request->file('file');
            $path = $file->store('imports', 'local');
            $fullPath = storage_path('app/' . $path);

            $rawData = $this->importPenjualanService->parseFile($fullPath);
            $validation = $this->importPenjualanService->validateData($rawData);

            @unlink($fullPath);

            return response()->json([
                'success' => true,
                'data' => $validation,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function saveImport(Request $request)
    {
        try {
            $data = $request->input('data');
            $janganUpdateStok = $request->input('jangan_update_stok', false);

            if (empty($data)) {
                throw new \Exception('Tidak ada data untuk disimpan');
            }

            $validatedData = [];
            foreach ($data as $item) {
                $produk = Produk::where('nama_produk', $item['produk']['nama_produk'])
                    ->where('warna', $item['produk']['warna'])
                    ->first();

                if (!$produk) {
                    throw new \Exception('Produk "' . $item['produk']['nama_produk'] . ' - ' . $item['produk']['warna'] . '" tidak ditemukan');
                }

                $validatedData[] = [
                    'tanggal' => $item['tanggal'],
                    'produk' => $produk,
                    'warna' => $item['produk']['warna'],
                    'jumlah' => (int) $item['jumlah'],
                    'harga_satuan' => (float) $item['harga_satuan'],
                    'subtotal' => (float) $item['subtotal'],
                ];
            }

            $result = $this->importPenjualanService->save($validatedData, $janganUpdateStok);

            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function syncPrices()
    {
        try {
            $result = $this->penjualanService->syncPrices();

            return redirect()->route('penjualan.index')
                ->with('success', "Sinkronisasi harga berhasil! {$result['updatedCount']} item harganya diperbarui dari {$result['syncCount']} total item.");
        } catch (\Exception $e) {
            return redirect()->route('penjualan.index')
                ->with('error', 'Gagal sinkronisasi harga: ' . $e->getMessage());
        }
    }

    public function destroyAggregated(Request $request)
    {
        $bulan = $request->bulan;
        $produkId = $request->produk_id;

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $penjualanIds = \Illuminate\Support\Facades\DB::table('penjualan as p')
                ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = ?", [$bulan])
                ->pluck('p.id')
                ->toArray();

            if (count($penjualanIds) > 0) {
                \Illuminate\Support\Facades\DB::table('detail_penjualan')
                    ->whereIn('id_penjualan', $penjualanIds)
                    ->where('id_produk', $produkId)
                    ->delete();

                foreach ($penjualanIds as $penjualanId) {
                    $detailCount = \Illuminate\Support\Facades\DB::table('detail_penjualan')
                        ->where('id_penjualan', $penjualanId)
                        ->count();

                    if ($detailCount == 0) {
                        \Illuminate\Support\Facades\DB::table('penjualan')
                            ->where('id', $penjualanId)
                            ->delete();
                    }
                }
            }

            \Illuminate\Support\Facades\DB::commit();

            Alert::success('Berhasil!!', 'Data penjualan berhasil di hapus');
            return redirect()->route('penjualan.index');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollback();
            Alert::error('Error', 'Gagal menghapus data: ' . $e->getMessage());
            return redirect()->route('penjualan.index');
        }
    }

    public function showDetailAggregated(Request $request)
    {
        $bulan = $request->bulan;
        $produkId = $request->produk_id;

        $details = \Illuminate\Support\Facades\DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'dp.id_penjualan', '=', 'p.id')
            ->join('produk as prod', 'dp.id_produk', '=', 'prod.id')
            ->where('dp.id_produk', $produkId)
            ->whereRaw("DATE_FORMAT(p.tanggal_penjualan, '%Y-%m') = ?", [$bulan])
            ->select(
                'dp.id',
                'p.tanggal_penjualan',
                'prod.nama_produk',
                'prod.warna',
                'dp.jumlah',
                'dp.harga_satuan',
                'dp.subtotal'
            )
            ->orderBy('p.tanggal_penjualan', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'bulan' => $bulan,
            'produk_id' => $produkId,
            'details' => $details
        ]);
    }

    public function updateDetail(Request $request, $id)
    {
        try {
            $request->validate([
                'jumlah' => 'required|numeric|min:1',
                'harga_satuan' => 'required|numeric|min:0',
            ]);

            $this->penjualanService->updateDetail($id, $request->jumlah, $request->harga_satuan);

            return response()->json([
                'success' => true,
                'message' => 'Detail berhasil diupdate'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update detail: ' . $e->getMessage()
            ], 400);
        }
    }

    public function destroyDetail($id)
    {
        try {
            $this->penjualanService->deleteDetail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal hapus detail: ' . $e->getMessage()
            ], 400);
        }
    }
}
