@extends('layouts.app')

@section('content')
    <div class="penjualan-container">
        @if ($message = Session::get('success'))
            <div class="alert alert-success" role="alert">
                <strong>Berhasil!</strong> {{ $message }}
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="alert alert-danger" role="alert">
                <strong>Error!</strong> {{ $message }}
            </div>
        @endif

        <div class="page-header">
            <div class="header-content">
                <h1 class="page-title"><i data-lucide="shopping-cart"></i> Daftar Penjualan</h1>
                <p class="page-subtitle">Kelola penjualan produk Anda</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <form id="syncPricesForm" action="{{ route('penjualan.syncPrices') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="button" onclick="confirmSyncPrices()" style="background: #27ae60; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 15px;">
                        <i data-lucide="refresh-cw"></i> Sinkronisasi Harga
                    </button>
                </form>
                <form id="deleteAllForm" action="{{ route('penjualan.deleteAll') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="button" onclick="confirmDeleteAll()" style="background: #e74c3c; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 15px;">
                        <i data-lucide="trash"></i> Hapus Semua
                    </button>
                </form>
                <a href="{{ route('penjualan.showImport') }}" class="btn-add-penjualan" style="background-color: #2980b9;">
                    <span><i data-lucide="file-down"></i></span> Import Penjualan
                </a>
                <a href="{{ route('penjualan.create') }}" class="btn-add-penjualan">
                    <span>+</span> Tambah Penjualan
                </a>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <div style="display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 30px;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <h2>Daftar Penjualan</h2>
                        <span style="color: #7f8c8d; font-size: 14px;">Menampilkan {{ $query->count() }} dari {{ $query->total() }} data</span>
                    </div>
                    <!-- Simple Search - Grid auto keeps it far right -->
                    <form action="{{ route('penjualan.index') }}" method="GET">
                        <input 
                            type="text" 
                            name="search" 
                            class="simple-search-input" 
                            placeholder="Cari nama produk atau warna."
                            value="{{ request('search') }}"
                        >
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="penjualan-table" id="penjualanTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Warna</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Total Belanja</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($query as $p)
                            <tr>
                                <td>{{ ($query->currentPage() - 1) * $query->perPage() + $loop->iteration }}</td>
                                <td>
                                    <span class="badge-produk">{{ $p->nama_produk }}</span>
                                </td>
                                <td>
                                    @if($p->warna)
                                        <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">{{ $p->warna }}</span>
                                    @else
                                        <span style="color: #95a5a6; font-size: 12px;">-</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_penjualan)->format('M Y') }}</td>
                                <td>
                                    <span style="background: #e8f4f8; color: #2980b9; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block;">{{ $p->total_jumlah }} pcs</span>
                                </td>
                                <td><span class="badge-price">Rp {{ number_format($p->total_belanja, 0, ',', '.') }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-detail" title="Lihat Detail" onclick="showDetail('{{ $p->tanggal_penjualan }}', {{ $p->produk_id }})" style="cursor: pointer; background: #3498db; border: none; padding: 8px 12px; border-radius: 6px; color: white;"><i data-lucide="eye"></i></button>
                                        <button class="btn-action btn-hapus" title="Hapus" onclick="deleteAggregated('{{ $p->tanggal_penjualan }}', {{ $p->produk_id }}, '{{ $p->nama_produk }}', '{{ $p->warna }}')" style="cursor: pointer; background: #e74c3c; border: none; padding: 8px 12px; border-radius: 6px; color: white;"><i data-lucide="trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="7" class="text-center">
                                    <div class="empty-state">
                                        <p class="empty-icon"><i data-lucide="inbox" style="font-size: 48px; color: #bdc3c7;"></i></p>
                                        <p class="empty-text">Tidak ada data penjualan</p>
                                        <p class="empty-subtext">Klik tombol "Tambah Penjualan" untuk membuat penjualan baru</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div style="padding: 20px; border-top: 1px solid #ecf0f1; display: flex; justify-content: center;">
                {{ $query->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>

    <script>
        // Re-initialize Lucide icons on page load
        setTimeout(function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
                console.log('✓ Lucide icons initialized for penjualan page');
            }
        }, 500);

        // Confirm Sync Prices
        function confirmSyncPrices() {
            Swal.fire({
                title: 'Sinkronisasi Harga?',
                text: 'Sinkronisasi harga akan update SEMUA harga penjualan dengan harga terbaru produk.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#27ae60',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('syncPricesForm').submit();
                }
            });
        }

        // Confirm Delete All
        function confirmDeleteAll() {
            Swal.fire({
                title: 'PERHATIAN!',
                text: 'Ini akan menghapus SEMUA data penjualan dan mengembalikan stok produk. Yakin ingin melanjutkan?',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: 'Ya, Hapus Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteAllForm').submit();
                }
            });
        }

        // Show detail modal
        function showDetail(tanggalPenjualan, produkId) {
            const bulan = tanggalPenjualan.substring(0, 7); // YYYY-MM
            
            fetch(`{{ route('penjualan.showDetailAggregated') }}?bulan=${bulan}&produk_id=${produkId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let html = `<table style="width: 100%;" class="detail-table">
                            <thead>
                                <tr style="border-bottom: 2px solid #ecf0f1;">
                                    <th style="text-align: left; padding: 10px;">Tanggal</th>
                                    <th style="text-align: left; padding: 10px;">Jumlah</th>
                                    <th style="text-align: left; padding: 10px;">Harga Satuan</th>
                                    <th style="text-align: left; padding: 10px;">Subtotal</th>
                                    <th style="text-align: center; padding: 10px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>`;
                        
                        data.details.forEach((detail, index) => {
                            html += `<tr style="border-bottom: 1px solid #ecf0f1;">
                                <td style="padding: 10px;">${new Date(detail.tanggal_penjualan).toLocaleDateString('id-ID')}</td>
                                <td style="padding: 10px;"><input type="number" id="jumlah-${detail.id}" value="${detail.jumlah}" class="jumlah-input" style="width: 80px; padding: 5px; border: 1px solid #bdc3c7; border-radius: 4px;"></td>
                                <td style="padding: 10px;"><input type="number" id="harga-${detail.id}" value="${detail.harga_satuan}" class="harga-input" style="width: 120px; padding: 5px; border: 1px solid #bdc3c7; border-radius: 4px;"></td>
                                <td style="padding: 10px;" id="subtotal-${detail.id}">Rp ${new Intl.NumberFormat('id-ID').format(detail.subtotal)}</td>
                                <td style="text-align: center; padding: 10px;">
                                    <button onclick="saveDetail(${detail.id})" class="btn-save-detail" style="background: #27ae60; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 12px;"><i data-lucide="save"></i> Simpan</button>
                                </td>
                            </tr>`;
                        });
                        
                        html += `</tbody></table>`;
                        
                        const modal = document.getElementById('detailModal');
                        const modalContent = document.getElementById('detailModalContent');
                        modalContent.innerHTML = html;
                        modal.style.display = 'block';

                        // Re-initialize Lucide icons for dynamically added content
                        if (typeof lucide !== 'undefined') {
                            lucide.createIcons();
                        }

                        // Add event listeners for calculating subtotal
                        data.details.forEach((detail) => {
                            const jumlahInput = document.getElementById(`jumlah-${detail.id}`);
                            const hargaInput = document.getElementById(`harga-${detail.id}`);
                            
                            const updateSubtotal = () => {
                                const jumlah = parseInt(jumlahInput.value) || 0;
                                const harga = parseInt(hargaInput.value) || 0;
                                const subtotal = jumlah * harga;
                                document.getElementById(`subtotal-${detail.id}`).textContent = `Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
                            };
                            
                            jumlahInput.addEventListener('change', updateSubtotal);
                            hargaInput.addEventListener('change', updateSubtotal);
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error',
                        text: 'Gagal mengambil detail: ' + error,
                        icon: 'error',
                        confirmButtonColor: '#e74c3c'
                    });
                });
        }

        // Save detail changes
        function saveDetail(detailId) {
            const jumlah = parseInt(document.getElementById(`jumlah-${detailId}`).value);
            const hargaSatuan = parseInt(document.getElementById(`harga-${detailId}`).value);

            if (isNaN(jumlah) || jumlah <= 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Jumlah harus lebih dari 0',
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
                return;
            }

            if (isNaN(hargaSatuan) || hargaSatuan <= 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Harga satuan harus lebih dari 0',
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
                return;
            }

            fetch(`{{ url('penjualan/detail') }}/${detailId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    jumlah: jumlah,
                    harga_satuan: hargaSatuan
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data berhasil diupdate!',
                        icon: 'success',
                        confirmButtonColor: '#27ae60'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    // Cek apakah error terkait stok
                    const isStockError = data.message && (data.message.includes('stok') || data.message.includes('Stok'));
                    
                    Swal.fire({
                        title: isStockError ? 'Error Validasi Stok!' : 'Error',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#e74c3c'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Error',
                    text: error.message || 'Gagal mengupdate data',
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
            });
        }

        // Delete aggregated sales
        function deleteAggregated(tanggalPenjualan, produkId, namaProduk, warna) {
            const bulan = tanggalPenjualan.substring(0, 7);
            const tanggalFormat = new Date(tanggalPenjualan).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            
            Swal.fire({
                title: ' Hapus Data?',
                html: `Yakin hapus data <strong>${namaProduk} (${warna})</strong> bulan <strong>${tanggalFormat}</strong>?<br><br><small style="color: #7f8c8d;">Ini akan menghapus semua transaksi untuk produk ini di bulan tersebut.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ route('penjualan.destroyAggregated') }}`;
                    form.innerHTML = `
                        @csrf
                        <input type="hidden" name="bulan" value="${bulan}">
                        <input type="hidden" name="produk_id" value="${produkId}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Close modal
        function closeDetailModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        // Auto submit search on input
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.simple-search-input');
            if (searchInput) {
                let timeout = null;
                searchInput.addEventListener('input', function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(function() {
                        searchInput.form.submit();
                    }, 500); // Auto submit setelah 500ms user stop typing
                });
            }
        });
    </script>

    <!-- Detail Modal -->
    <div id="detailModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
        <div style="background-color: white; margin: 5% auto; padding: 20px; border-radius: 8px; width: 90%; max-width: 800px; max-height: 80vh; overflow-y: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px;">
                <h2 style="margin: 0; color: #2c3e50;">Detail Penjualan</h2>
                <button onclick="closeDetailModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: #7f8c8d;">×</button>
            </div>
            <div id="detailModalContent">
                <!-- Detail table will be inserted here -->
            </div>
        </div>
    </div>

    <style>
        /* Simple Search Input */
        .simple-search-input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            width: 250px;
            transition: all 0.3s ease;
        }

        .simple-search-input:focus {
            outline: none;
            border-color: #FAC900;
            box-shadow: 0 0 0 2px rgba(250, 201, 0, 0.1);
        }

        .simple-search-input::placeholder {
            color: #999;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table thead {
            background-color: #ecf0f1;
        }

        .detail-table th {
            padding: 10px;
            text-align: left;
            color: #2c3e50;
            font-weight: 600;
        }

        .detail-table td {
            padding: 10px;
            border-bottom: 1px solid #ecf0f1;
        }

        .jumlah-input {
            width: 80px;
            padding: 5px;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            font-family: Arial, sans-serif;
        }

        .btn-delete-detail:hover {
            background: #c0392b !important;
        }

        .penjualan-container {
            width: 100%;
            padding-left: 40px;
            padding-right: 40px;
            padding-top: 20px;
            padding-bottom: 20px;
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

        .btn-add-penjualan {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 15px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add-penjualan:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(250, 201, 0, 0.3);
            text-decoration: none;
            color: #2c3e50;
        }

        .table-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 20px;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .table-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .search-input {
            padding: 8px 15px;
            border: 1px solid #ecf0f1;
            border-radius: 6px;
            font-size: 14px;
            width: 200px;
        }

        .search-input:focus {
            outline: none;
            border-color: #FAC900;
            box-shadow: 0 0 5px rgba(250, 201, 0, 0.2);
        }

        .table-responsive {
            overflow-x: auto;
        }

        .penjualan-table {
            width: 100%;
            border-collapse: collapse;
        }

        .penjualan-table thead {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
        }

        .penjualan-table thead th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .penjualan-table tbody td {
            padding: 15px 20px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 14px;
        }

        .penjualan-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge-price {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }

        .badge-produk {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
            margin-right: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-action {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-detail {
            background: #3498db;
            color: white;
        }

        .btn-detail:hover {
            background: #2980b9;
            transform: scale(1.05);
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background: #d68910;
            transform: scale(1.05);
        }

        .btn-hapus {
            background: #e74c3c;
            color: white;
        }

        .btn-hapus:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .empty-row {
            background-color: #f8f9fa;
        }

        .empty-state {
            padding: 40px 20px;
            text-align: center;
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

        .empty-subtext {
            font-size: 13px;
            color: #7f8c8d;
            margin: 5px 0 0 0;
        }
    </style>

@endsection
