@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-1">Laporan Peramalan Penjualan</h1>
            <p class="text-muted">Lihat dan kelola data peramalan penjualan dengan filter dan export</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Filter Data</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('forecast.laporan-table') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai"
                           value="{{ $filters['tanggal_mulai'] ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai"
                           value="{{ $filters['tanggal_selesai'] ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label for="product_id" class="form-label">Produk</label>
                    <select class="form-control select2" id="product_id" name="product_id">
                        <option value="">-- Semua Produk --</option>
                        @foreach($produk as $p)
                            <option value="{{ $p->id }}"
                                {{ ($filters['product_id'] ?? null) == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_produk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="per_page" class="form-label">Per Page</label>
                    <select class="form-control" id="per_page" name="per_page">
                        <option value="10">10</option>
                        <option value="25" selected>25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>

                <div class="col-md-12 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="{{ route('forecast.laporan-table') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="row mb-4">
        <div class="col-md-12">
            <form method="POST" action="{{ route('forecast.laporan-export-excel') }}" style="display: inline;">
                @csrf
                <input type="hidden" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                <input type="hidden" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
                <input type="hidden" name="product_id" value="{{ $filters['product_id'] ?? '' }}">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export to Excel
                </button>
            </form>

            <form method="POST" action="{{ route('forecast.laporan-export-pdf') }}" style="display: inline;">
                @csrf
                <input type="hidden" name="tanggal_mulai" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                <input type="hidden" name="tanggal_selesai" value="{{ $filters['tanggal_selesai'] ?? '' }}">
                <input type="hidden" name="product_id" value="{{ $filters['product_id'] ?? '' }}">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Export to PDF
                </button>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Data Peramalan (Total: {{ $pagination['total'] }} baris)</h5>
        </div>
        <div class="card-body">
            @if(count($rows) > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="forecastTable">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Alpha</th>
                                <th>Beta</th>
                                <th>Gamma</th>
                                <th>Periode</th>
                                <th>Bulan-Tahun</th>
                                <th>Forecast</th>
                                <th>MAPE</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    <td>{{ $row['no'] }}</td>
                                    <td>{{ $row['tanggal'] }}</td>
                                    <td>{{ $row['produk'] }}</td>
                                    <td>{{ $row['alpha'] }}</td>
                                    <td>{{ $row['beta'] }}</td>
                                    <td>{{ $row['gamma'] }}</td>
                                    <td>{{ $row['periode'] }}</td>
                                    <td>{{ $row['bulan_tahun'] }}</td>
                                    <td>{{ number_format($row['forecast'], 2, ',', '.') }}</td>
                                    <td>{{ $row['mape'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p class="text-muted">
                            Menampilkan {{ $pagination['from'] }} hingga {{ $pagination['to'] }}
                            dari {{ $pagination['total'] }} data
                        </p>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="Page navigation" class="float-end">
                            <ul class="pagination">
                                @if($pagination['current_page'] > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ route('forecast.laporan-table', array_merge(request()->all(), ['page' => 1])) }}">
                                            First
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="{{ route('forecast.laporan-table', array_merge(request()->all(), ['page' => $pagination['current_page'] - 1])) }}">
                                            Previous
                                        </a>
                                    </li>
                                @endif

                                @for($i = 1; $i <= $pagination['last_page']; $i++)
                                    @if($i == $pagination['current_page'])
                                        <li class="page-item active">
                                            <span class="page-link">{{ $i }}</span>
                                        </li>
                                    @elseif($i <= 3 || $i >= ($pagination['last_page'] - 2) || abs($i - $pagination['current_page']) <= 1)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ route('forecast.laporan-table', array_merge(request()->all(), ['page' => $i])) }}">
                                                {{ $i }}
                                            </a>
                                        </li>
                                    @elseif($i == 4 || $i == ($pagination['last_page'] - 3))
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    @endif
                                @endfor

                                @if($pagination['current_page'] < $pagination['last_page'])
                                    <li class="page-item">
                                        <a class="page-link" href="{{ route('forecast.laporan-table', array_merge(request()->all(), ['page' => $pagination['current_page'] + 1])) }}">
                                            Next
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="{{ route('forecast.laporan-table', array_merge(request()->all(), ['page' => $pagination['last_page']])) }}">
                                            Last
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center py-5">
                    <h5>Tidak ada data</h5>
                    <p class="mb-0">Tidak ada data peramalan yang sesuai dengan filter yang Anda pilih.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .select2 {
        width: 100% !important;
    }

    .table-responsive {
        max-height: 600px;
        overflow-y: auto;
    }

    .table thead {
        position: sticky;
        top: 0;
    }

    .btn-group-custom {
        display: flex;
        gap: 5px;
    }

    .pagination {
        margin: 0;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2 if available
        if (typeof $.fn.select2 === 'function') {
            $('.select2').select2({
                theme: 'bootstrap-5',
                allowClear: true,
                placeholder: '-- Pilih Produk --'
            });
        }
    });
</script>
@endsection
