@extends('layouts.app')

@section('content')
<div style="width: 100%; padding-left: 40px; padding-right: 40px; padding-top: 20px; padding-bottom: 20px; box-sizing: border-box;">
    
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <strong>Berhasil!</strong> {{ $message }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; flex-wrap: wrap; gap: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: #2c3e50; margin: 0;"><i data-lucide="package"></i> Data Produk</h1>
            <p style="color: #7f8c8d; margin: 5px 0 0 0;">Kelola daftar produk kaos Anda</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <form id="deleteAllProdukForm" action="{{ route('produk.deleteAll') }}" method="POST" style="display: inline;">
                @csrf
                <button type="button" onclick="confirmDeleteAllProduk()" style="background: #e74c3c; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 15px;">
                    <i data-lucide="trash"></i> Hapus Semua
                </button>
            </form>
            <a href="{{ route('produk.create') }}" style="background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%); color: #2c3e50; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 15px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <span>+</span> Tambah Produk
            </a>
        </div>
    </div>

    <div style="background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); overflow: hidden;">
        <div style="padding: 20px; border-bottom: 1px solid #ecf0f1;">
            <h2 style="margin: 0; font-size: 18px; font-weight: 600; color: #2c3e50;">Daftar Produk</h2>
        </div>

        <!-- Show Entries Control & Search -->
        <div style="padding: 15px 20px; display: flex; align-items: center; gap: 15px; border-bottom: 1px solid #ecf0f1; flex-wrap: wrap; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <label style="color: #2c3e50; font-size: 14px; font-weight: 500;">Show</label>
                <select id="produkEntries" style="padding: 8px 12px; border: 1px solid #ecf0f1; border-radius: 6px; font-size: 14px; cursor: pointer;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span style="color: #7f8c8d; font-size: 14px;">entries</span>
            </div>
            <input type="text" id="searchInput" placeholder="Cari nama produk atau warna..." style="padding: 8px 15px; border: 1px solid #ecf0f1; border-radius: 6px; font-size: 14px; width: 220px;">
        </div>

        <div style="overflow-x: auto;">
            <table id="produkTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f8f9fa;">
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">No</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">NAMA PRODUK</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">WARNA</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">STOK</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">HARGA</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">TERAKHIR UPDATE</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #2c3e50; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #ecf0f1;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $p)
                        <tr style="border-bottom: 1px solid #ecf0f1;">
                            <td style="padding: 15px; color: #2c3e50;">{{ $loop->iteration }}</td>
                            <td style="padding: 15px; color: #2c3e50;">
                                <span style="background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%); color: #2c3e50; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">{{ $p->nama_produk }}</span>
                            </td>
                            <td style="padding: 15px; color: #2c3e50;">
                                @if($p->warna)
                                    <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">{{ $p->warna }}</span>
                                @else
                                    <span style="color: #95a5a6; font-size: 13px;">-</span>
                                @endif
                            </td>
                            <td style="padding: 15px; color: #2c3e50;">
                                <span style="background-color: #d4edda; color: #155724; padding: 6px 10px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-block;">{{ $p->stok }}</span>
                            </td>
                            <td style="padding: 15px; color: #2c3e50;">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td style="padding: 15px; color: #7f8c8d; font-size: 13px;">{{ $p->created_at->format('Y-m-d') }}</td>
                            <td style="padding: 15px;">
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route('produk.edit', $p->id) }}" style="background: none; border: 1px solid #ecf0f1; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-size: 16px; transition: all 0.2s ease; text-decoration: none; display: inline-block; text-align: center;" title="Edit"><i data-lucide="edit"></i></a>
                                    <form id="deleteProdukForm{{ $p->id }}" action="{{ route('produk.destroy', $p->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" style="background: none; border: 1px solid #ecf0f1; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-size: 16px; transition: all 0.2s ease;" title="Hapus" onclick="confirmDeleteProduk({{ $p->id }}, '{{ $p->nama_produk }}', '{{ $p->warna }}');"><i data-lucide="trash" style="color: #e74c3c;"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 40px 15px; text-align: center;">
                                <p style="font-size: 48px; margin: 0;"><i data-lucide="inbox" style="color: #bdc3c7;"></i></p>
                                <p style="font-size: 16px; font-weight: 600; color: #2c3e50; margin: 10px 0 5px 0;">Tidak ada data produk</p>
                                <p style="font-size: 14px; color: #7f8c8d; margin: 0;">Klik tombol "Tambah Produk" untuk menambahkan produk baru</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Entries Info -->
        <div style="padding: 15px 20px; border-top: 1px solid #ecf0f1; font-size: 13px; color: #7f8c8d;">
            <span id="produkInfo">Menampilkan <strong id="produkStart">1</strong> sampai <strong id="produkEnd">10</strong> dari <strong id="produkTotal">0</strong> entries</span>
        </div>
    </div>

</div>

    <script>
    // Initialize Lucide icons
    function initLucide() {
        setTimeout(function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
                console.log('✓ Lucide icons initialized for produk.blade.php');
            }
        }, 500);
    }

    // Confirm Delete All Produk
    function confirmDeleteAllProduk() {
        Swal.fire({
            title: 'PERHATIAN!',
            text: 'Ini akan menghapus SEMUA produk dari database. Yakin ingin melanjutkan?',
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#95a5a6',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteAllProdukForm').submit();
            }
        });
    }

    // Confirm Delete Single Produk
    function confirmDeleteProduk(produkId, namaProduk, warna) {
        Swal.fire({
            title: ' Hapus Produk?',
            html: `Yakin hapus produk <strong>${namaProduk}</strong> (${warna || 'Tanpa Warna'})?<br><br><small style="color: #7f8c8d;">Data ini akan dihapus dari database.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#95a5a6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteProdukForm' + produkId).submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const table = document.getElementById('produkTable');
        const entriesSelect = document.getElementById('produkEntries');
        const searchInput = document.getElementById('searchInput');
        let allRows = Array.from(table.querySelectorAll('tbody tr'));

        // Restore saved entries preference
        const savedEntries = localStorage.getItem('produk_entries');
        if (savedEntries) {
            entriesSelect.value = savedEntries;
        }

        function updateTable() {
            const entriesPerPage = parseInt(entriesSelect.value);
            const searchTerm = searchInput.value.toLowerCase();
            
            // Filter rows based on search
            let visibleRows = allRows.filter(row => {
                const productCell = row.cells[1];
                const warnaCell = row.cells[2];
                const productText = productCell ? productCell.innerText.toLowerCase() : '';
                const warnaText = warnaCell ? warnaCell.innerText.toLowerCase() : '';
                return productText.includes(searchTerm) || warnaText.includes(searchTerm) || searchTerm === '';
            });

            // Hide/show based on entries limit
            allRows.forEach((row, index) => {
                const isInSearchResults = visibleRows.includes(row);
                const isWithinEntriesLimit = visibleRows.indexOf(row) < entriesPerPage;
                row.style.display = (isInSearchResults && isWithinEntriesLimit) ? '' : 'none';
            });

            // Update entries info
            const displayedCount = visibleRows.length;
            const startIndex = displayedCount > 0 ? 1 : 0;
            const endIndex = Math.min(entriesPerPage, displayedCount);
            
            document.getElementById('produkStart').textContent = startIndex;
            document.getElementById('produkEnd').textContent = displayedCount > 0 ? endIndex : 0;
            document.getElementById('produkTotal').textContent = displayedCount;

            // Save entries preference to localStorage
            localStorage.setItem('produk_entries', entriesPerPage);
        }

        entriesSelect.addEventListener('change', updateTable);
        searchInput.addEventListener('keyup', updateTable);
        updateTable();

        // Initialize Lucide icons
        initLucide();
    });
    </script>
@endsection

@section('js')
<script>
    // Show success message as Sweet Alert if it exists
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.alert.alert-success');
        if (successAlert) {
            const message = successAlert.querySelector('strong').nextSibling.textContent.trim();
            successAlert.style.display = 'none';
            
            Swal.fire({
                title: 'Berhasil!',
                text: message,
                icon: 'success',
                confirmButtonColor: '#27ae60'
            });
        }
    });
</script>
@endsection
