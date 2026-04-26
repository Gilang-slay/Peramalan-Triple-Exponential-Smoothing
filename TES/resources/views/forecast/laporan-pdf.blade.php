<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peramalan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }

        .info-section {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 4px;
        }

        .info-section p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            background-color: #d3d3d3;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }

        th {
            font-weight: bold;
            background-color: #d3d3d3;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PERAMALAN PENJUALAN</h2>
        <p>{{ date('d-m-Y H:i:s') }}</p>
    </div>

    @if($currentResult)
        <div class="info-section">
            <p><strong>Produk:</strong> {{ $currentResult['produk'] }}</p>
            <p><strong>Tanggal Peramalan:</strong> {{ $currentResult['tanggal_peramalan'] }}</p>
            <p><strong>Parameter:</strong> Alpha: {{ $currentResult['alpha'] }} | Beta: {{ $currentResult['beta'] }} | Gamma: {{ $currentResult['gamma'] }}</p>
            <p><strong>Periode:</strong> {{ $currentResult['periode'] }} bulan | <strong>MAPE:</strong> {{ $currentResult['mape'] }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th class="text-center">Alpha</th>
                    <th class="text-center">Beta</th>
                    <th class="text-center">Gamma</th>
                    <th class="text-center">Periode</th>
                    <th>Bulan-Tahun</th>
                    <th class="text-right">Forecast</th>
                    <th class="text-center">MAPE</th>
                </tr>
            </thead>
            <tbody>
                @foreach($currentResult['tableRows'] as $row)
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
            <p>Laporan ini digenerate secara otomatis oleh sistem TES</p>
        </div>
    @else
        <div class="alert" style="padding: 10px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px;">
            <p>Tidak ada data untuk ditampilkan</p>
        </div>
    @endif
</body>
</html>
