@extends('layouts.app')

@section('content')
<style>
    .laporan-container {
        width: 100%;
        padding: 30px;
        box-sizing: border-box;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .header-content h1 {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    .page-subtitle {
        color: #7f8c8d;
        margin: 5px 0 0 0;
    }

    .filter-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-bottom: 20px;
    }

    .filter-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input,
    .form-group select {
        padding: 10px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #FAC900;
        box-shadow: 0 0 0 0.2rem rgba(250, 201, 0, 0.25);
    }

    .btn-filter {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        color: #2c3e50;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(250, 201, 0, 0.4);
    }

    .btn-export {
        background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        text-decoration: none;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        border-left: 4px solid #FAC900;
    }

    .stat-label {
        font-size: 12px;
        color: #7f8c8d;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
    }

    .table-card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .table-header {
        padding: 20px;
        border-bottom: 1px solid #ecf0f1;
    }

    .table-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table thead {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        color: #2c3e50;
    }

    table thead th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    table tbody td {
        padding: 15px 20px;
        border-bottom: 1px solid #ecf0f1;
        font-size: 14px;
    }

    table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
    }

    .badge-yellow {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        color: #2c3e50;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-icon {
        font-size: 48px;
        margin-bottom: 10px;
    }

    .empty-text {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }
</style>

<div class="laporan-container">
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="page-header">
        <div class="header-content">
            <h1><i data-lucide="bar-chart-2"></i> Laporan Penjualan</h1>
            <p class="page-subtitle">Analisis dan monitoring penjualan produk Anda</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('pemilik.laporan-penjualan-export', request()->query()) }}" class="btn-export">
                <i data-lucide="save"></i> Export ke CSV
            </a>
            <form action="{{ route('pemilik.laporan-penjualan-export-pdf', request()->query()) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-export" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);">
                    <i data-lucide="save"></i> Export ke PDF
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <form method="GET" action="{{ route('pemilik.laporan-penjualan') }}" class="filter-row">
            <div class="form-group">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" value="{{ request('tanggal_awal') }}">
            </div>

            <div class="form-group">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
            </div>

            <div class="form-group">
                <label for="id_produk">Produk</label>
                <select name="id_produk" id="id_produk">
                    <option value="">-- Semua Produk --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id }}" {{ request('id_produk') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-filter"><i data-lucide="search"></i> Filter</button>
        </form>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Penjualan</div>
            <div class="stat-value">Rp {{ number_format($total_penjualan, 0, ',', '.') }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-value">{{ $jumlah_transaksi }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Rata-rata Penjualan</div>
            <div class="stat-value">Rp {{ number_format($rata_rata_penjualan, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Top Products -->
    @if($topProducts->count() > 0)
    <div class="table-card">
        <div class="table-header">
            <h2><i data-lucide="trophy"></i> Top 5 Produk Terjual</h2>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Total Jumlah Terjual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $index => $product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge badge-yellow">{{ $product->nama_produk }}</span></td>
                        <td><strong>{{ $product->total_jumlah }} Unit</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Detailed Report -->
    <div class="table-card">
        <div class="table-header">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; width: 100%;">
                <h2>Detail Penjualan</h2>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="color: #2c3e50; font-size: 14px; font-weight: 500;">Show</label>
                    <select id="perPageSelect" style="padding: 8px 12px; border: 1px solid #ecf0f1; border-radius: 6px; font-size: 14px; cursor: pointer;">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span style="color: #7f8c8d; font-size: 14px;">entries</span>
                </div>
            </div>
        </div>

        @if($penjualan->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Penjualan</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    @if($penjualan->count() > 0)
                        @foreach($penjualan as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $detail->penjualan->no_penjualan }}</strong></td>
                            <td>{{ $detail->penjualan->tanggal_penjualan->format('d-m-Y') }}</td>
                            <td><span class="badge badge-yellow">{{ $detail->produk->nama_produk }}</span></td>
                            <td>{{ $detail->jumlah }} Unit</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($detail->penjualan->total_belanja, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada detail penjualan</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <p class="empty-icon"><i data-lucide="inbox" style="font-size: 48px; color: #bdc3c7;"></i></p>
            <p class="empty-text">Tidak ada data penjualan</p>
            <p style="color: #7f8c8d; font-size: 14px; margin-top: 8px;">
                Coba ubah filter atau mulai buat penjualan baru
            </p>
        </div>
        @endif
    </div>

    <!-- Pagination Links -->
    <div style="display: flex; justify-content: center; padding: 20px;">
        {{ $penjualan->appends(request()->query())->links('vendor.pagination.custom') }}
    </div>
</div>

<script>
    document.getElementById('perPageSelect').addEventListener('change', function() {
        const currentParams = new URLSearchParams(window.location.search);
        currentParams.set('per_page', this.value);
        window.location.search = currentParams.toString();
    });
</script>

@endsection
