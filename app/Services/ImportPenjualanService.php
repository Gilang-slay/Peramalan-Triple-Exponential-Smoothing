<?php

namespace App\Services;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class ImportPenjualanService
{
    /**
     * Parse file Excel atau CSV untuk import penjualan
     * Format file: No | Tanggal | Nama Produk | Warna | Jumlah | Harga Satuan
     */
    public function parseFile($filePath)
    {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if ($ext === 'csv') {
            return $this->parseCSV($filePath);
        } else if ($ext === 'xlsx' || $ext === 'xls') {
            return $this->parseExcel($filePath);
        }

        throw new \Exception('Format file tidak didukung. Gunakan Excel (.xlsx) atau CSV.');
    }

    /**
     * Parse file CSV
     */
    private function parseCSV($filePath)
    {
        $data = [];
        $row = 0;

        if (($handle = fopen($filePath, "r")) !== FALSE) {
            while (($row_data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row++;

                // Skip header row
                if ($row === 1) {
                    continue;
                }

                // Skip empty rows
                if (empty(array_filter($row_data))) {
                    continue;
                }

                $data[] = [
                    'no' => $row_data[0] ?? null,
                    'tanggal' => trim($row_data[1] ?? ''),
                    'nama_produk' => trim($row_data[2] ?? ''),
                    'warna' => trim($row_data[3] ?? ''),
                    'jumlah' => trim($row_data[4] ?? ''),
                    'harga_satuan' => trim($row_data[5] ?? ''),
                    'row' => $row,
                ];
            }
            fclose($handle);
        }

        return $data;
    }

    /**
     * Parse file Excel (.xlsx atau .xls)
     * Menggunakan DOM Parser untuk better namespace handling
     */
    private function parseExcel($filePath)
    {
        if (strtolower(pathinfo($filePath, PATHINFO_EXTENSION)) === 'xls') {
            throw new \Exception('Format .xls tidak langsung didukung. Silakan convert ke .xlsx atau gunakan CSV.');
        }

        try {
            $data = [];
            $zip = new \ZipArchive();

            if (!$zip->open($filePath)) {
                throw new \Exception('File Excel tidak valid atau rusak');
            }

            // Read worksheet
            $xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            if (!$xmlSheet) {
                throw new \Exception('Tidak dapat menemukan lembar kerja di file Excel');
            }

            // Read shared strings for lookups
            $sharedStrings = [];
            $xmlStringsFile = $zip->getFromName('xl/sharedStrings.xml');
            if ($xmlStringsFile) {
                try {
                    $dom = new \DOMDocument();
                    libxml_use_internal_errors(true);
                    $dom->loadXML($xmlStringsFile);
                    libxml_clear_errors();

                    $xpath = new \DOMXPath($dom);
                    $xpath->registerNamespace('ss', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

                    // Get all si (string item) elements - use XPath to get t directly
                    $tList = $xpath->query('//ss:si/ss:t | //si/t');
                    $stringIndex = 0;
                    foreach ($tList as $tNode) {
                        $sharedStrings[$stringIndex] = $tNode->nodeValue;
                        $stringIndex++;
                    }
                } catch (\Exception $e) {
                    // Fallback - leave empty
                    $sharedStrings = [];
                }
            }

            // Parse worksheet with DOM (does better job with namespaces)
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadXML($xmlSheet);
            libxml_clear_errors();

            $xpath = new \DOMXPath($dom);
            $xpath->registerNamespace('ss', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

            // Find all rows - try both with and without namespace
            $rowList = $xpath->query('//ss:row | //row');

            if ($rowList->length === 0) {
                throw new \Exception('Tidak dapat menemukan rows di dalam worksheet');
            }

            // Process rows
            $rowNum = 0;
            foreach ($rowList as $rowNode) {
                $rowNum++;

                // Skip header row
                if ($rowNum === 1) {
                    continue;
                }

                // Extract cell values in order
                $cellValues = [];

                // Get cell elements using childNodes
                foreach ($rowNode->childNodes as $cellNode) {
                    // Skip text nodes, only process element nodes
                    if ($cellNode->nodeType !== XML_ELEMENT_NODE) {
                        continue;
                    }

                    $value = '';

                    // Get value from v element - iterate child nodes
                    foreach ($cellNode->childNodes as $childNode) {
                        if ($childNode->nodeName === 'v') {
                            $value = $childNode->nodeValue;
                            break;
                        }
                    }

                    // Check if it's a shared string reference (t='s')
                    $cellType = '';
                    if ($cellNode instanceof \DOMElement) {
                        $cellType = $cellNode->getAttribute('t');
                    }

                    if ($cellType === 's' && isset($sharedStrings[(int) $value])) {
                        $value = $sharedStrings[(int) $value];
                    }

                    $cellValues[] = trim($value);
                }

                // Skip if less than 3 non-empty cells
                $nonEmpty = count(array_filter($cellValues));
                if ($nonEmpty < 3) {
                    continue;
                }

                // Ensure we have at least 6 columns
                while (count($cellValues) < 6) {
                    $cellValues[] = '';
                }

                // Build row data
                $rowData = [
                    'no' => $cellValues[0] ?? '',
                    'tanggal' => trim($cellValues[1] ?? ''),
                    'nama_produk' => trim($cellValues[2] ?? ''),
                    'warna' => trim($cellValues[3] ?? ''),
                    'jumlah' => trim($cellValues[4] ?? ''),
                    'harga_satuan' => trim($cellValues[5] ?? ''),
                    'row' => $rowNum,
                ];

                $data[] = $rowData;
            }

            $zip->close();
            return $data;
        } catch (\Exception $e) {
            throw new \Exception('Gagal membaca file Excel: ' . $e->getMessage());
        }
    }

    /**
     * Validasi data sebelum import
     */
    public function validateData($data)
    {
        $errors = [];
        $validated = [];
        $totalQtyPerProduct = []; // Track total quantity per product

        foreach ($data as $item) {
            $rowErrors = [];

            // Validasi tanggal
            $tanggal = $item['tanggal'];
            if (!$this->isValidDate($tanggal)) {
                $rowErrors[] = 'Format tanggal tidak valid (gunakan YYYY-MM-DD)';
            }

            // Validasi nama produk - HARUS ADA, tidak auto-create
            $produk = Produk::where('nama_produk', trim($item['nama_produk']))
                ->where('warna', trim($item['warna']))
                ->first();

            if (!$produk) {
                $rowErrors[] = 'Produk "' . trim($item['nama_produk']) . ' (' . trim($item['warna']) . ')" tidak ditemukan di sistem. Tambahkan produk dulu sebelum import.';
            }

            // Validasi jumlah
            if (!is_numeric($item['jumlah']) || (int) $item['jumlah'] <= 0) {
                $rowErrors[] = 'Jumlah harus berupa angka positif';
            }

            // Validasi harga satuan
            if (!is_numeric($item['harga_satuan']) || (float) $item['harga_satuan'] < 0) {
                $rowErrors[] = 'Harga satuan harus berupa angka positif';
            }

            // Track total quantity per product for stock validation (only if produk valid)
            if ($produk) {
                $produkKey = $produk->id;
                if (!isset($totalQtyPerProduct[$produkKey])) {
                    $totalQtyPerProduct[$produkKey] = [
                        'nama' => $produk->nama_produk,
                        'warna' => $produk->warna,
                        'stok' => $produk->stok,
                        'total_qty' => 0
                    ];
                }
                $totalQtyPerProduct[$produkKey]['total_qty'] += (int) $item['jumlah'];
            }

            if (!empty($rowErrors)) {
                $errors[$item['row']] = $rowErrors;
            } else {
                $validated[] = [
                    'tanggal' => $tanggal,
                    'produk' => $produk,
                    'warna' => trim($item['warna']),
                    'jumlah' => (int) $item['jumlah'],
                    'harga_satuan' => (float) $item['harga_satuan'],
                    'subtotal' => (int) $item['jumlah'] * (float) $item['harga_satuan'],
                    'row' => $item['row'],
                ];
            }
        }

        // Validasi stok setelah semua baris diproses
        foreach ($totalQtyPerProduct as $produkId => $info) {
            if ($info['stok'] < $info['total_qty']) {
                $errors['stok_' . $produkId] = [
                    "Stok produk '{$info['nama']} ({$info['warna']})' tidak cukup! Stok: {$info['stok']}, Total diminta: {$info['total_qty']}"
                ];
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => $validated,
            'total_rows' => count($data),
            'valid_rows' => count($validated),
        ];
    }

    /**
     * Validasi format tanggal
     */
    private function isValidDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    /**
     * Simpan data penjualan
     */
    public function save($validatedData, $skipStokUpdate = false)
    {
        DB::beginTransaction();

        try {
            // Group data by BULAN (Year-Month) untuk membuat penjualan
            $groupedByMonth = [];
            foreach ($validatedData as $item) {
                // Extract year-month from tanggal (e.g., 2023-01-15 -> 2023-01)
                $yearMonth = substr($item['tanggal'], 0, 7);
                if (!isset($groupedByMonth[$yearMonth])) {
                    $groupedByMonth[$yearMonth] = [];
                }
                $groupedByMonth[$yearMonth][] = $item;
            }

            $savedCount = 0;

            // Sort by year-month to process in order
            ksort($groupedByMonth);

            foreach ($groupedByMonth as $yearMonth => $items) {
                $total_belanja = 0;
                foreach ($items as $item) {
                    $total_belanja += $item['subtotal'];
                }

                // Generate nomor penjualan
                $no_penjualan = $this->generateNoPenjualan();

                // Use first day of month as tanggal_penjualan
                $tanggal_penjualan = $yearMonth . '-01';

                // Buat record penjualan
                $penjualan = Penjualan::create([
                    'no_penjualan' => $no_penjualan,
                    'tanggal_penjualan' => $tanggal_penjualan,
                    'total_belanja' => $total_belanja,
                ]);

                // Buat detail penjualan
                foreach ($items as $item) {
                    DetailPenjualan::create([
                        'id_penjualan' => $penjualan->id,
                        'id_produk' => $item['produk']->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Update stok produk only if not skipped
                    if (!$skipStokUpdate) {
                        $item['produk']->stok -= $item['jumlah'];
                        $item['produk']->save();
                    }
                }

                $savedCount++;
            }

            DB::commit();

            $stokMessage = $skipStokUpdate ? ' (stok tidak diupdate)' : '';
            return [
                'success' => true,
                'message' => "Berhasil import {$savedCount} penjualan dari " . count($validatedData) . ' item' . $stokMessage,
            ];
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception('Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Generate nomor penjualan yang unique
     */
    private function generateNoPenjualan()
    {
        // Get the highest existing number
        $lastPenjualan = Penjualan::orderByRaw("CAST(SUBSTRING(no_penjualan, 2) AS UNSIGNED) DESC")->first();

        if ($lastPenjualan) {
            // Extract number from last penjualan (e.g., P0036 -> 36)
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
        } while ($counter <= 99999); // Safety limit

        throw new \Exception('Tidak dapat generate nomor penjualan yang unik');
    }
}

