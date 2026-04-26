@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Produk</h3>
        <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah Produk</a>
    </div>

    @if($produk->isEmpty())
        <div class="alert alert-info">Belum ada produk.</div>
    @else
        <table class="table table-hover align-middle">
            <thead class="table-header-produk">
                <tr>
                    <th style="width:40px">#</th>
                    <th>NAMA PRODUK</th>
                    <th style="width:100px">WARNA</th>
                    <th style="width:120px">STOK</th>
                    <th style="width:140px">HARGA</th>
                    <th style="width:150px">TERAKHIR UPDATE</th>
                    <th style="width:140px">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produk as $item)
                <tr>
                    <td>{{ ($produk->currentPage() - 1) * $produk->perPage() + $loop->iteration }}</td>
                    <td>
                        <span class="bg-warning text-dark rounded-pill px-3 py-1" style="font-weight:600">
                            {{ $item->nama_produk }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-info text-white rounded-pill px-3 py-2">
                            {{ $item->warna ?? '-' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-success text-white rounded-pill px-3 py-2">
                            {{ $item->stok }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->updated_at ? $item->updated_at->format('Y-m-d') : '-' }}</td>
                    <td>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <a href="{{ route('produk.edit', $item->id) }}" title="Edit" class="btn-aksi-edit">
                                <i data-lucide="edit"></i>
                            </a>

                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline; margin: 0;" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button title="Hapus" type="submit" class="btn-aksi-hapus">
                                    <i data-lucide="trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Pagination -->
    <div style="display: flex; justify-content: center; margin-top: 30px;">
        {{ $produk->links('vendor.pagination.custom') }}
    </div>
</div>

<style>
    /* Header tabel kuning konsisten dengan penjualan */
    .table-header-produk {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%) !important;
    }

    .table-header-produk th {
        color: #2c3e50 !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 15px 12px !important;
        border: none !important;
    }

    /* Styling tombol aksi konsisten dengan penjualan index */
    .btn-aksi-edit {
        cursor: pointer !important;
        background: #3498db !important;
        border: none !important;
        padding: 8px 12px !important;
        border-radius: 6px !important;
        color: white !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 0.3s ease !important;
    }

    .btn-aksi-edit:hover {
        background: #2980b9 !important;
        text-decoration: none !important;
        color: white !important;
    }

    .btn-aksi-hapus {
        cursor: pointer !important;
        background: #e74c3c !important;
        border: none !important;
        padding: 8px 12px !important;
        border-radius: 6px !important;
        color: white !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 0.3s ease !important;
    }

    .btn-aksi-hapus:hover {
        background: #c0392b !important;
    }
</style>

<script>
    // Re-initialize Lucide icons for produk page
    setTimeout(function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
            console.log('✓ Lucide icons initialized for produk page');
        } else {
            console.error('✗ Lucide not available on produk page');
        }
    }, 500);
</script>
@endsection