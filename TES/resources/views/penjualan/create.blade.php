@extends('layouts.app')

@section('content')
    <div class="form-penjualan-container">

        <form action="{{ route('penjualan.store') }}" method="POST" class="form-card">
            @csrf

            <!-- Informasi Penjualan Section -->
            <div class="form-section">
                <div class="section-header">
                    <h3 class="section-title"><i data-lucide="clipboard-list"></i> Informasi Penjualan</h3>
                </div>
                
                <div class="form-row-2">
                    <div class="form-group">
                        <label>No. Penjualan</label>
                        <input type="text" name="no_penjualan" class="form-control" value="{{ $no_penjualan }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Penjualan *</label>
                        <input type="date" name="tanggal_penjualan" class="form-control" required value="{{ old('tanggal_penjualan', now()->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            <!-- Daftar Produk Section -->
            <div class="form-section">
                <div class="section-header">
                    <h3 class="section-title"><i data-lucide="package"></i> Daftar Produk</h3>
                </div>
                
                <div class="details-wrapper">
                    <div class="table-header-row">
                        <div class="col-produk">Produk</div>
                        <div class="col-jumlah">Jumlah</div>
                        <div class="col-harga">Harga Satuan</div>
                        <div class="col-subtotal">Subtotal</div>
                        <div class="col-action">Aksi</div>
                    </div>

                    <div id="detailContainer" class="details-container">
                        <div class="detail-item">
                            <div class="detail-row">
                                <div class="form-group col-produk">
                                    <select name="detail_penjualan[0][id_produk]" class="form-control produk-select" required onchange="updateHarga(this)">
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($produk as $p)
                                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">{{ $p->nama_produk }} - Rp {{ number_format($p->harga, 2, ',', '.') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-jumlah">
                                    <input type="number" name="detail_penjualan[0][jumlah]" class="form-control jumlah-input" min="1" required onchange="calculateSubtotal(this)">
                                </div>
                                <div class="form-group col-harga">
                                    <input type="number" name="detail_penjualan[0][harga_satuan]" class="form-control harga-satuan-input" step="0.01" required onchange="calculateSubtotal(this)">
                                </div>
                                <div class="form-group col-subtotal">
                                    <input type="text" class="form-control subtotal-display" readonly>
                                </div>
                                <div class="form-group col-action">
                                    <button type="button" class="btn-hapus-detail" onclick="removeDetail(this)" style="display:none;">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-tambah-detail" onclick="addDetail()">+ Tambah Produk</button>
            </div>

            <!-- Total Section -->
            <div class="form-section total-section">
                <div class="total-display">
                    <span class="total-label">Total Belanja:</span>
                    <span class="total-amount" id="totalBelanja">Rp 0</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <a href="{{ route('penjualan.index') }}" class="btn-cancel"><i data-lucide="arrow-left"></i> Kembali</a>
                <button type="submit" class="btn-submit"><i data-lucide="save"></i> Simpan Penjualan</button>
            </div>
        </form>
    </div>

    <style>
        .form-penjualan-container {
            width: 100%;
            padding-left: 40px;
            padding-right: 40px;
            padding-top: 20px;
            padding-bottom: 20px;
            box-sizing: border-box;
        }

        .form-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            padding: 35px;
        }

        .form-section {
            margin-bottom: 35px;
            padding-bottom: 35px;
            border-bottom: 1px solid #ecf0f1;
        }

        .form-section:last-of-type {
            border-bottom: none;
        }

        .section-header {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
            padding-bottom: 12px;
            border-bottom: 3px solid #FAC900;
            display: inline-block;
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #ecf0f1;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #FAC900;
            box-shadow: 0 0 0 3px rgba(250, 201, 0, 0.1);
        }

        .form-control:disabled,
        .form-control[readonly] {
            background-color: #f5f5f5;
            color: #7f8c8d;
            cursor: not-allowed;
        }

        /* Styling untuk option placeholder agar lebih terlihat */
        select.form-control,
        .produk-select {
            color: #2c3e50 !important;
            font-weight: 500;
        }
        
        select.form-control option,
        .produk-select option {
            color: #2c3e50 !important;
            font-weight: 500;
        }
        
        select.form-control option[value=""],
        .produk-select option[value=""] {
            color: #34495e !important;
            font-weight: 600;
        }

        /* Details Wrapper */
        .details-wrapper {
            margin-bottom: 15px;
            border: 1px solid #ecf0f1;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-header-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1.2fr 1.2fr 80px;
            gap: 0;
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            padding: 15px 20px;
            font-weight: 600;
            color: #2c3e50;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #f5b800;
        }

        .details-container {
            max-height: 600px;
            overflow-y: auto;
        }

        .detail-item {
            border-bottom: 1px solid #ecf0f1;
            padding: 15px 20px;
            background: #fff;
            transition: background-color 0.2s;
        }

        .detail-item:hover {
            background-color: #f9f9f9;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1.2fr 1.2fr 80px;
            gap: 15px;
            align-items: flex-end;
        }

        .col-produk,
        .col-jumlah,
        .col-harga,
        .col-subtotal,
        .col-action {
            margin-bottom: 0;
        }

        .btn-tambah-detail {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-tambah-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(39, 174, 96, 0.3);
        }

        .btn-hapus-detail {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-hapus-detail:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        /* Total Section */
        .total-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #ecf0f1 100%);
            padding: 30px;
            border-radius: 10px;
            border: 1px solid #ddd;
            margin-bottom: 30px;
            border-bottom: none;
        }

        .total-display {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
        }

        .total-amount {
            font-size: 36px;
            font-weight: 700;
            color: #FAC900;
            text-shadow: 0 2px 4px rgba(250, 201, 0, 0.2);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            padding-top: 20px;
        }

        .btn-cancel {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 14px;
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
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(250, 201, 0, 0.35);
        }

        @media (max-width: 768px) {
            .form-row-2 {
                grid-template-columns: 1fr;
            }

            .detail-row,
            .table-header-row {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 20px;
            }

            .table-header-row {
                display: none;
            }

            .detail-item {
                margin-bottom: 15px;
                border: 1px solid #ecf0f1;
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

        let detailCount = 1;

        function addDetail() {
            const container = document.getElementById('detailContainer');
            const newDetail = document.createElement('div');
            newDetail.className = 'detail-item';
            newDetail.innerHTML = `
                <div class="detail-row">
                    <div class="form-group col-produk">
                        <select name="detail_penjualan[${detailCount}][id_produk]" class="form-control produk-select" required onchange="updateHarga(this)">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produk as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">{{ $p->nama_produk }} - Rp {{ number_format($p->harga, 2, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-jumlah">
                        <input type="number" name="detail_penjualan[${detailCount}][jumlah]" class="form-control jumlah-input" min="1" required onchange="calculateSubtotal(this)">
                    </div>
                    <div class="form-group col-harga">
                        <input type="number" name="detail_penjualan[${detailCount}][harga_satuan]" class="form-control harga-satuan-input" step="0.01" required onchange="calculateSubtotal(this)">
                    </div>
                    <div class="form-group col-subtotal">
                        <input type="text" class="form-control subtotal-display" readonly>
                    </div>
                    <div class="form-group col-action">
                        <button type="button" class="btn-hapus-detail" onclick="removeDetail(this)">Hapus</button>
                    </div>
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
