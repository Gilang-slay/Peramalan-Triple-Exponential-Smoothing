<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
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

        .stats-section {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-box {
            padding: 10px;
            background-color: #f5f5f5;
            border-left: 3px solid #FAC900;
            border-radius: 4px;
        }

        .stat-label {
            font-size: 11px;
            color: #666;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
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

        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN</h2>
        <p>{{ date('d-m-Y H:i:s') }}</p>
    </div>

    <!-- Statistics Section -->
    <div class="stats-section">
        <div class="stat-box">
            <div class="stat-label">TOTAL PENJUALAN</div>
            <div class="stat-value">Rp {{ number_format($data['total_penjualan'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">JUMLAH TRANSAKSI</div>
            <div class="stat-value">{{ $data['jumlah_transaksi'] }}</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">RATA-RATA PENJUALAN</div>
            <div class="stat-value">Rp {{ number_format($data['rata_rata_penjualan'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Filter Info -->
    @if($filters['tanggal_awal'] || $filters['tanggal_akhir'] || $filters['id_produk'])
    <div class="info-section">
        <p><strong>Filter Laporan:</strong></p>
        @if($filters['tanggal_awal'])
            <p>Tanggal Awal: {{ \Carbon\Carbon::createFromFormat('Y-m-d', $filters['tanggal_awal'])->format('d-m-Y') }}</p>
        @endif
        @if($filters['tanggal_akhir'])
            <p>Tanggal Akhir: {{ \Carbon\Carbon::createFromFormat('Y-m-d', $filters['tanggal_akhir'])->format('d-m-Y') }}</p>
        @endif
        @if($filters['id_produk'])
            <p>Produk: {{ $data['penjualan']->first()?->detailPenjualan->first()?->produk->nama_produk ?? 'N/A' }}</p>
        @endif
    </div>
    @endif

    <!-- Top Products Section -->
    @if($data['topProducts'] && $data['topProducts']->count() > 0)
    <div class="section-title">TOP 5 PRODUK TERJUAL</div>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Produk</th>
                <th class="text-right">Total Jumlah Terjual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['topProducts'] as $index => $product)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $product->nama_produk }}</td>
                <td class="text-right">{{ $product->total_jumlah }} Unit</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Detailed Report Section -->
    <div class="section-title">DETAIL PENJUALAN</div>
    @if($data['penjualan'] && $data['penjualan']->count() > 0)
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>No Penjualan</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Total Belanja</th>
            </tr>
        </thead>
        <tbody>
            <?php $rowNum = 1; ?>
            @foreach($data['penjualan'] as $p)
                @forelse($p->detailPenjualan as $detail)
                <tr>
                    <td class="text-center">{{ $rowNum++ }}</td>
                    <td>{{ $p->no_penjualan }}</td>
                    <td>{{ $p->tanggal_penjualan->format('d-m-Y') }}</td>
                    <td>{{ $detail->produk->nama_produk }}</td>
                    <td class="text-center">{{ $detail->jumlah }} Unit</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->total_belanja, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada detail penjualan</td>
                </tr>
                @endforelse
            @endforeach
        </tbody>
    </table>
    @else
    <div class="info-section">
        <p>Tidak ada data penjualan untuk periode yang dipilih</p>
    </div>
    @endif

    <div class="footer">
        <p>Laporan ini digenerate secara otomatis oleh sistem TES</p>
        <p>Generated on {{ date('d-m-Y H:i:s') }}</p>
    </div>
</body>
</html>
