@extends('layouts.app')

@section('content')
    <div class="form-penjualan-container">
        <div class="form-header">
            <h1>Edit Penjualan</h1>
            <p class="form-subtitle">Perbarui data penjualan dan detail produk</p>
        </div>

        <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST" class="form-card">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="section-title">Informasi Penjualan</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>No. Penjualan</label>
                        <input type="text" name="no_penjualan" class="form-control" value="{{ $penjualan->no_penjualan }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Penjualan *</label>
                        <input type="date" name="tanggal_penjualan" class="form-control" required value="{{ $penjualan->tanggal_penjualan }}">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">Daftar Produk</h3>
                
                <div id="detailContainer" class="details-container">
                    @foreach ($penjualan->detailPenjualan as $index => $detail)
                        <div class="detail-item">
                            <div class="detail-row">
                                <div class="form-group">
                                    <label>Produk *</label>
                                    <select name="detail_penjualan[{{ $index }}][id_produk]" class="form-control produk-select" required onchange="updateHarga(this)">
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($produk as $p)
                                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" {{ $p->id == $detail->id_produk ? 'selected' : '' }}>{{ $p->nama_produk }} - Rp {{ number_format($p->harga, 2, ',', '.') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Jumlah *</label>
                                    <input type="number" name="detail_penjualan[{{ $index }}][jumlah]" class="form-control jumlah-input" min="1" required value="{{ $detail->jumlah }}" onchange="calculateSubtotal(this)">
                                </div>
                                <div class="form-group">
                                    <label>Harga Satuan *</label>
                                    <input type="number" name="detail_penjualan[{{ $index }}][harga_satuan]" class="form-control harga-satuan-input" step="0.01" required value="{{ $detail->harga_satuan }}" onchange="calculateSubtotal(this)">
                                </div>
                                <div class="form-group">
                                    <label>Subtotal</label>
                                    <input type="text" class="form-control subtotal-display" readonly value="{{ number_format($detail->subtotal, 0, ',', '.') }}">
                                </div>
                                <button type="button" class="btn-hapus-detail" onclick="removeDetail(this)">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn-tambah-detail" onclick="addDetail()">+ Tambah Produk Lain</button>
            </div>

            <div class="form-section total-section">
                <h3 class="total-label">Total Belanja</h3>
                <div class="total-amount">
                    <span id="totalBelanja">Rp {{ number_format($penjualan->total_belanja, 2, ',', '.') }}</span>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('penjualan.index') }}" class="btn-cancel">← Kembali</a>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <style>
        .form-penjualan-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px 0;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0 0 5px 0;
        }

        .form-subtitle {
            color: #7f8c8d;
            margin: 0;
        }

        .form-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .form-section {
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #ecf0f1;
        }

        .form-section:last-of-type {
            border-bottom: none;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #FAC900;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ecf0f1;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #FAC900;
            box-shadow: 0 0 5px rgba(250, 201, 0, 0.2);
        }

        .detail-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr 80px;
            gap: 15px;
            margin-bottom: 15px;
            align-items: flex-end;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .btn-tambah-detail {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-tambah-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .btn-hapus-detail {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-hapus-detail:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            border: none;
        }

        .total-label {
            font-size: 14px;
            font-weight: 600;
            color: #7f8c8d;
            margin: 0 0 10px 0;
            border-bottom: none;
            padding-bottom: 0;
        }

        .total-amount {
            font-size: 32px;
            font-weight: 700;
            color: #FAC900;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-cancel {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-cancel:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
            text-decoration: none;
            color: white;
        }

        .btn-submit {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(250, 201, 0, 0.3);
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .detail-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        // SweetAlert untuk validation errors dan session error
        document.addEventListener('DOMContentLoaded', function() {
            @if (is_object($errors) && $errors->any())
                const errorMessages = [
                    @foreach ($errors->all() as $error)
                        @json($error),
                    @endforeach
                ];
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Gagal!',
                        html: '<ul style="text-align: left; margin-top: 10px;">' +
                              errorMessages.map(msg => '<li style="margin-bottom: 8px;">' + msg + '</li>').join('') +
                              '</ul>',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#e74c3c'
                    });
                }
            @endif

            @if (session('error'))
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Error Validasi Stok!',
                        text: @json(session('error')),
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#e74c3c'
                    });
                }
            @endif
        });

        let detailCount = {{ count($penjualan->detailPenjualan) }};

        function addDetail() {
            const container = document.getElementById('detailContainer');
            const newDetail = document.createElement('div');
            newDetail.className = 'detail-item';
            newDetail.innerHTML = `
                <div class="detail-row">
                    <div class="form-group">
                        <label>Produk *</label>
                        <select name="detail_penjualan[${detailCount}][id_produk]" class="form-control produk-select" required onchange="updateHarga(this)">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">{{ $p->nama_produk }} - Rp {{ number_format($p->harga, 2, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah *</label>
                        <input type="number" name="detail_penjualan[${detailCount}][jumlah]" class="form-control jumlah-input" min="1" required onchange="calculateSubtotal(this)">
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan *</label>
                        <input type="number" name="detail_penjualan[${detailCount}][harga_satuan]" class="form-control harga-satuan-input" step="0.01" required onchange="calculateSubtotal(this)">
                    </div>
                    <div class="form-group">
                        <label>Subtotal</label>
                        <input type="text" class="form-control subtotal-display" readonly>
                    </div>
                    <button type="button" class="btn-hapus-detail" onclick="removeDetail(this)">Hapus</button>
                </div>
            `;
            container.appendChild(newDetail);
            detailCount++;
            updateHapusButtonVisibility();
        }

        function removeDetail(btn) {
            btn.closest('.detail-item').remove();
            updateHapusButtonVisibility();
            calculateTotal();
        }

        function updateHapusButtonVisibility() {
            const items = document.querySelectorAll('.detail-item');
            items.forEach((item, index) => {
                const btn = item.querySelector('.btn-hapus-detail');
                btn.style.display = items.length > 1 ? 'block' : 'none';
            });
        }

        function updateHarga(select) {
            const harga = select.options[select.selectedIndex].dataset.harga;
            const row = select.closest('.detail-row');
            const hargaInput = row.querySelector('.harga-satuan-input');
            hargaInput.value = harga;
            calculateSubtotal(hargaInput);
        }

        function calculateSubtotal(input) {
            const row = input.closest('.detail-row');
            const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
            const harga = parseFloat(row.querySelector('.harga-satuan-input').value) || 0;
            const subtotal = jumlah * harga;
            row.querySelector('.subtotal-display').value = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(subtotal);
            calculateTotal();
        }

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.detail-row').forEach(row => {
                const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
                const harga = parseFloat(row.querySelector('.harga-satuan-input').value) || 0;
                total += jumlah * harga;
            });
            document.getElementById('totalBelanja').textContent = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(total);
        }

        updateHapusButtonVisibility();
    </script>
@endsection
