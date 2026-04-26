<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Peramalan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0;
            padding: 0;
        }

        .header p {
            font-size: 10px;
            color: #666;
            margin: 5px 0 0 0;
        }

        .filter-info {
            background-color: #f5f5f5;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 10px;
        }

        .filter-info p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #667eea;
            color: white;
        }

        th {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }

        td {
            border: 1px solid #ddd;
            padding: 6px;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f0f0f0;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: right;
        }

        .highlight-total {
            background-color: #e8e8e8;
            font-weight: bold;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Peramalan Penjualan</h1>
        <p>Tanggal Export: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    @if(!empty($filters['tanggal_mulai']) || !empty($filters['tanggal_selesai']) || !empty($filters['product_id']))
        <div class="filter-info">
            <p><strong>Filter yang Diterapkan:</strong></p>
            @if(!empty($filters['tanggal_mulai']))
                <p>Tanggal Mulai: {{ \Carbon\Carbon::createFromFormat('Y-m-d', $filters['tanggal_mulai'])->format('d-m-Y') }}</p>
            @endif
            @if(!empty($filters['tanggal_selesai']))
                <p>Tanggal Selesai: {{ \Carbon\Carbon::createFromFormat('Y-m-d', $filters['tanggal_selesai'])->format('d-m-Y') }}</p>
            @endif
            @if(!empty($filters['product_id']))
                @php
                    $selectedProduk = collect($produk)->firstWhere('id', $filters['product_id']);
                @endphp
                @if($selectedProduk)
                    <p>Produk: {{ $selectedProduk->nama_produk }}</p>
                @endif
            @endif
        </div>
    @endif

    @if(count($rows) > 0)
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 12%;">Produk</th>
                    <th class="text-center" style="width: 7%;">Alpha</th>
                    <th class="text-center" style="width: 7%;">Beta</th>
                    <th class="text-center" style="width: 7%;">Gamma</th>
                    <th class="text-center" style="width: 7%;">Periode</th>
                    <th style="width: 10%;">Bulan-Tahun</th>
                    <th class="text-right" style="width: 10%;">Forecast</th>
                    <th class="text-center" style="width: 8%;">MAPE</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td class="text-center">{{ $row['no'] }}</td>
                        <td>{{ $row['tanggal'] }}</td>
                        <td>{{ $row['produk'] }}</td>
                        <td class="text-center">{{ $row['alpha'] }}</td>
                        <td class="text-center">{{ $row['beta'] }}</td>
                        <td class="text-center">{{ $row['gamma'] }}</td>
                        <td class="text-center">{{ $row['periode'] }}</td>
                        <td>{{ $row['bulan_tahun'] }}</td>
                        <td class="text-right">{{ number_format($row['forecast'], 2, ',', '.') }}</td>
                        <td class="text-center">{{ $row['mape'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>Total Baris: {{ count($rows) }}</p>
            <p>Halaman dibuat otomatis oleh Sistem Informasi</p>
        </div>
    @else
        <div style="text-align: center; padding: 50px 0; color: #999;">
            <p>Tidak ada data sesuai dengan filter yang dipilih</p>
        </div>
    @endif
</body>
</html>
