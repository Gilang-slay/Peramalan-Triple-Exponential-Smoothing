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
        margin-right: 10px;
    }

    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        text-decoration: none;
    }

    .btn-export.pdf {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    }

    .btn-export.pdf:hover {
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.4);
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
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination a, .pagination span {
        padding: 8px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        text-decoration: none;
        color: #2c3e50;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        border-color: #FAC900;
        color: #2c3e50;
    }

    .pagination .active {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        color: #2c3e50;
        border-color: #FAC900;
    }

    .pagination .disabled {
        color: #bbb;
        cursor: not-allowed;
    }

    .table-footer {
        padding: 20px;
        border-top: 1px solid #ecf0f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .entries-control {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .entries-control select {
        padding: 6px 10px;
        border: 1px solid #e0e0e0;
        border-radius: 4px;
        font-size: 13px;
    }

    .entries-info {
        font-size: 13px;
        color: #7f8c8d;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 48px;
        margin-bottom: 15px;
        color: #bbb;
    }

    .empty-text {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }

    .export-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .export-buttons form {
        display: inline;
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
            <h1><i data-lucide="trending-up"></i> Laporan Peramalan</h1>
            <p class="page-subtitle">Data historis peramalan penjualan produk</p>
        </div>
        <div class="export-buttons">
            <form method="POST" action="{{ route('forecast.laporan-export-excel') }}">
                @csrf
                <input type="hidden" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                <input type="hidden" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
                <input type="hidden" name="product_id" value="{{ $filters['product_id'] ?? '' }}">
                <input type="hidden" name="page" value="{{ $pagination['current_page'] ?? 1 }}">
                <button type="submit" class="btn-export">
                    <i data-lucide="download"></i> Export Excel
                </button>
            </form>

            <form method="POST" action="{{ route('forecast.laporan-export-pdf') }}">
                @csrf
                <input type="hidden" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                <input type="hidden" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
                <input type="hidden" name="product_id" value="{{ $filters['product_id'] ?? '' }}">
                <input type="hidden" name="page" value="{{ $pagination['current_page'] ?? 1 }}">
                <button type="submit" class="btn-export pdf">
                    <i data-lucide="download"></i> Export PDF
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-card">
        <form method="GET" action="{{ route('forecast.laporan') }}" class="filter-row">
            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
            </div>

            <div class="form-group">
                <label for="product_id">Produk</label>
                <select name="product_id" id="product_id">
                    <option value="">-- Semua Produk --</option>
                    @foreach($produk as $p)
                        <option value="{{ $p->id }}" {{ ($filters['product_id'] ?? null) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-filter"><i data-lucide="search"></i> Cari</button>
        </form>
    </div>

    <!-- Data Table -->
    <div class="table-card">
        @if($currentResult)
            <div class="table-header">
                <h2><i data-lucide="table"></i> Data Peramalan</h2>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Alpha (α)</th>
                            <th>Beta (β)</th>
                            <th>Gamma (γ)</th>
                            <th>Periode</th>
                            <th>Bulan-Tahun</th>
                            <th>Forecast</th>
                            <th>MAPE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($currentResult['tableRows'] as $index => $row)
                            <tr>
                                <td>{{ $row['no'] }}</td>
                                <td>{{ $row['tanggal'] }}</td>
                                <td>{{ $row['produk'] }}</td>
                                <td>{{ $row['alpha'] }}</td>
                                <td>{{ $row['beta'] }}</td>
                                <td>{{ $row['gamma'] }}</td>
                                <td>{{ $row['periode'] }}</td>
                                <td>{{ $row['bulan_tahun'] }}</td>
                                <td>{{ number_format($row['forecast'], 0, ',', '.') }}</td>
                                <td>{{ $row['mape'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="table-footer">
                <div style="flex-grow: 1;"></div>
                <div class="pagination">
                    @if($pagination['current_page'] > 1)
                        <a href="{{ route('forecast.laporan', array_merge($filters, ['page' => 1])) }}">First</a>
                        <a href="{{ route('forecast.laporan', array_merge($filters, ['page' => $pagination['current_page'] - 1])) }}">Previous</a>
                    @else
                        <span class="disabled">First</span>
                        <span class="disabled">Previous</span>
                    @endif

                    @for($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['last_page'], $pagination['current_page'] + 2); $i++)
                        @if($i == $pagination['current_page'])
                            <span class="active">{{ $i }}</span>
                        @else
                            <a href="{{ route('forecast.laporan', array_merge($filters, ['page' => $i])) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    @if($pagination['current_page'] < $pagination['last_page'])
                        <a href="{{ route('forecast.laporan', array_merge($filters, ['page' => $pagination['current_page'] + 1])) }}">Next</a>
                        <a href="{{ route('forecast.laporan', array_merge($filters, ['page' => $pagination['last_page']])) }}">Last</a>
                    @else
                        <span class="disabled">Next</span>
                        <span class="disabled">Last</span>
                    @endif
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📊</div>
                <p class="empty-text">Tidak ada data peramalan</p>
                <p style="color: #7f8c8d; margin: 5px 0 0 0;">Tidak ada data yang sesuai dengan filter yang Anda pilih</p>
            </div>
        @endif
    </div>
</div>
@endsection
