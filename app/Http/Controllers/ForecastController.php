<?php

namespace App\Http\Controllers;

use App\Services\ForecastService;
use App\Services\ForecastReportService;
use App\Services\TripleExponentialSmoothingService;
use App\Models\Produk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ForecastController extends Controller
{
    protected $forecastService;
    protected $forecastReportService;

    public function __construct(ForecastService $forecastService, ForecastReportService $forecastReportService)
    {
        $this->forecastService = $forecastService;
        $this->forecastReportService = $forecastReportService;
    }

    public function index()
    {
        $produk = $this->forecastService->getAllProducts();
        $earliestDate = $this->forecastService->getEarliestHistoricalDate();
        return view('forecast.index', compact('produk', 'earliestDate'));
    }

    /**
     * Run forecast calculation
     */
    public function runForecast(Request $request)
    {
        try {
            $validated = $request->validate([
                'forecast_type' => 'required|in:total,produk',
                'produk_id' => 'required_if:forecast_type,produk|nullable|exists:produk,id',
                'forecast_periods' => 'required|integer|min:1|max:48',
                'start_date' => 'required|date_format:Y-m-d',
                'end_date' => 'required|date_format:Y-m-d|after:start_date',
                'alpha' => 'required|numeric|min:0|max:1',
                'beta' => 'required|numeric|min:0|max:1',
                'gamma' => 'required|numeric|min:0|max:1',
            ]);

            $result = $this->forecastService->runForecast($validated);

            if (!$result['success']) {
                return response()->json($result, 400);
            }

            $request->session()->put('forecast_result', $result['session']);

            return response()->json($result['response']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export forecast to Excel
     */
    public function exportToExcel(Request $request)
    {
        try {
            $data = $request->validate([
                'forecast_label' => 'required|string',
                'forecast' => 'required|array',
            ]);

            $csv = "Forecast Penjualan - " . $data['forecast_label'] . "\n";
            $csv .= "Bulan,Forecast,Lower Bound,Upper Bound\n";

            foreach ($data['forecast'] as $item) {
                $csv .= "{$item['date']},{$item['forecast_value']},{$item['lower_bound_value']},{$item['upper_bound_value']}\n";
            }

            return response($csv)
                ->header('Content-Type', 'text/csv; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename=forecast_' . date('Y-m-d_H-i-s') . '.csv');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import data from Excel
     */
    public function importData(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls,csv|max:5120',
                'forecast_type' => 'required|in:total,produk',
                'produk_id' => 'required_if:forecast_type,produk|nullable|exists:produk,id',
            ]);

            $file = $request->file('file');
            $path = $file->store('imports', 'local');

            $data = $this->parseExcelFile(storage_path('app/' . $path));

            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File format tidak sesuai'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'File berhasil diimport',
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Parse Excel/CSV file
     */
    private function parseExcelFile($filePath)
    {
        $data = [];

        if (($handle = fopen($filePath, 'r')) !== false) {
            $header = fgetcsv($handle);

            while (($row = fgetcsv($handle)) !== false) {
                if (!empty($row[0]) && is_numeric($row[1])) {
                    $data[] = [
                        'date' => $row[0],
                        'value' => (float) $row[1]
                    ];
                }
            }
            fclose($handle);
        }

        return $data;
    }

    /**
     * Get forecast history
     */
    public function history()
    {
        return view('forecast.history');
    }

    /**
     * Display forecast report page with pagination per forecast result
     */
    public function laporan(Request $request)
    {
        $page = $request->get('page', 1);

        $filters = [
            'tanggal_mulai' => $request->get('tanggal_mulai'),
            'tanggal_selesai' => $request->get('tanggal_selesai'),
            'product_id' => $request->get('product_id'),
        ];

        $result = $this->forecastReportService->getFilteredResults($filters, $page);
        $produk = $this->forecastReportService->getAllProducts();

        return view('forecast.laporan', [
            'currentResult' => $result['currentResult'],
            'pagination' => $result['pagination'],
            'produk' => $produk,
            'filters' => $filters,
        ]);
    }

    public function laporanPemilik(Request $request)
    {
        $page = $request->get('page', 1);

        $filters = [
            'tanggal_mulai' => $request->get('tanggal_mulai'),
            'tanggal_selesai' => $request->get('tanggal_selesai'),
            'product_id' => $request->get('product_id'),
        ];

        $result = $this->forecastReportService->getFilteredResults($filters, $page);
        $produk = $this->forecastReportService->getAllProducts();

        return view('forecast.laporan-pemilik', [
            'currentResult' => $result['currentResult'],
            'pagination' => $result['pagination'],
            'produk' => $produk,
            'filters' => $filters,
        ]);
    }

    /**
     * Export forecast report to Excel (current page only)
     */
    public function exportLaporanExcel(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $filters = [
                'tanggal_mulai' => $request->get('tanggal_mulai'),
                'tanggal_selesai' => $request->get('tanggal_selesai'),
                'product_id' => $request->get('product_id'),
            ];

            // Get current forecast result (1 page = 1 forecast)
            $result = $this->forecastReportService->getFilteredResults($filters, $page);

            if (!$result['currentResult']) {
                return redirect()->back()->with('error', 'Tidak ada data untuk di-export');
            }

            // Generate CSV for current forecast result
            $csv = "LAPORAN PERAMALAN PENJUALAN\n";
            $csv .= "Produk: " . $result['currentResult']['produk'] . "\n";
            $csv .= "Tanggal Peramalan: " . $result['currentResult']['tanggal_peramalan'] . "\n";
            $csv .= "Alpha: " . $result['currentResult']['alpha'] . " | Beta: " . $result['currentResult']['beta'] . " | Gamma: " . $result['currentResult']['gamma'] . " | Periode: " . $result['currentResult']['periode'] . " | MAPE: " . $result['currentResult']['mape'] . "\n";
            $csv .= "Tanggal Export: " . date('d-m-Y H:i:s') . "\n\n";

            $csv .= "No,Tanggal,Produk,Alpha,Beta,Gamma,Periode,Bulan-Tahun,Forecast,MAPE\n";

            foreach ($result['currentResult']['tableRows'] as $row) {
                $csv .= "{$row['no']},{$row['tanggal']},{$row['produk']},{$row['alpha']},{$row['beta']},{$row['gamma']},{$row['periode']},{$row['bulan_tahun']},{$row['forecast']},{$row['mape']}\n";
            }

            $filename = 'Laporan_Peramalan_' . str_replace(' ', '_', $result['currentResult']['produk']) . '_' . date('Y-m-d_H-i-s') . '.csv';

            return response($csv)
                ->header('Content-Type', 'text/csv; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename=' . $filename);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error saat export: ' . $e->getMessage());
        }
    }

    /**
     * Export forecast report to PDF (current page only)
     */
    public function exportLaporanPdf(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $filters = [
                'tanggal_mulai' => $request->get('tanggal_mulai'),
                'tanggal_selesai' => $request->get('tanggal_selesai'),
                'product_id' => $request->get('product_id'),
            ];

            // Get current forecast result (1 page = 1 forecast)
            $result = $this->forecastReportService->getFilteredResults($filters, $page);

            if (!$result['currentResult']) {
                return redirect()->back()->with('error', 'Tidak ada data untuk di-export');
            }

            $pdf = Pdf::loadView('forecast.laporan-pdf', [
                'currentResult' => $result['currentResult'],
            ]);

            $filename = 'Laporan_Peramalan_' . str_replace(' ', '_', $result['currentResult']['produk']) . '_' . date('Y-m-d_H-i-s') . '.pdf';
            return $pdf->download($filename);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error saat export PDF: ' . $e->getMessage());
        }
    }
}
