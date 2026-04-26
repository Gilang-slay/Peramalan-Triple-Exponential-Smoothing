@extends('layouts.app')

@section('content')
    <div class="show-penjualan-container">
        <div class="show-header">
            <a href="{{ route('penjualan.index') }}" class="btn-back">← Kembali</a>
            <h1>Detail Penjualan</h1>
        </div>

        <div class="detail-card">
            <div class="info-section">
                <h3>Informasi Penjualan</h3>
                <div class="info-row">
                    <div class="info-item">
                        <label>No. Penjualan</label>
                        <p>{{ $penjualan->no_penjualan }}</p>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Penjualan</label>
                        <p>{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d-m-Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="table-section">
                <h3>Detail Produk</h3>
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan->detailPenjualan as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->produk->nama_produk }}</td>
                                <td class="text-center">{{ $detail->jumlah }}</td>
                                <td class="text-right">Rp {{ number_format($detail->harga_satuan, 2, ',', '.') }}</td>
                                <td class="text-right"><strong>Rp {{ number_format($detail->subtotal, 2, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="total-section">
                <div class="total-row">
                    <span>Total Belanja:</span>
                    <span class="total-amount">Rp {{ number_format($penjualan->total_belanja, 2, ',', '.') }}</span>
                </div>
            </div>

            <div class="action-section">
                <a href="{{ route('penjualan.edit', $penjualan->id) }}" class="btn-edit"><i data-lucide="edit"></i> Edit</a>
            </div>
        </div>
    </div>

    <style>
        .show-penjualan-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px 0;
        }

        .show-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .btn-back {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
            text-decoration: none;
            color: white;
        }

        .show-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }

        .detail-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .info-section, .table-section {
            padding: 25px;
            border-bottom: 1px solid #ecf0f1;
        }

        .table-section {
            padding: 25px;
        }

        .info-section h3, .table-section h3 {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #FAC900;
        }

        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item label {
            display: block;
            font-weight: 600;
            color: #7f8c8d;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-item p {
            font-size: 16px;
            color: #2c3e50;
            margin: 0;
            font-weight: 500;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table thead {
            background: #f8f9fa;
        }

        .detail-table thead th {
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-table tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 14px;
        }

        .detail-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-section {
            padding: 25px;
            background: #f8f9fa;
            border-bottom: 1px solid #ecf0f1;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .total-amount {
            color: #FAC900;
            font-size: 24px;
        }

        .action-section {
            padding: 20px 25px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-edit, .btn-delete {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background: #d68910;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .info-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
