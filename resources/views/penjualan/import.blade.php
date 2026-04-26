@extends('layouts.app')

@section('content')
    <div class="form-penjualan-container">
        <h1><i data-lucide="file-down"></i> Import Penjualan</h1>

        @if (is_object($errors) && $errors->any())
            <div class="alert alert-danger">
                <strong>Gagal!</strong> Ada kesalahan:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Upload Section -->
        <div class="form-card">
            <div class="form-section">
                <div class="section-header">
                    <h3 class="section-title"><i data-lucide="upload"></i> Upload File</h3>
                </div>

                <div class="form-group">
                    <label>Pilih File (Excel atau CSV)</label>
                    <div class="file-upload-area" id="uploadArea">
                        <input type="file" id="fileInput" accept=".csv,.xlsx,.xls" style="display: none;">
                        <div class="upload-icon"><i data-lucide="folder-open"></i></div>
                        <p class="upload-text">Drag & drop file di sini atau klik untuk browse</p>
                        <small style="color: #999;">Format: Excel (.xlsx) atau CSV | Max: 5MB</small>
                    </div>
                </div>

                <div class="form-group">
                    <a href="{{ route('penjualan.downloadTemplate') }}" class="link-download-template" style="color: #2980b9; text-decoration: none; font-weight: 500;">
                        <i data-lucide="download"></i> Download template file CSV
                    </a>
                </div>

                <div class="form-group">
                    <small style="color: #666;">
                        <strong>Format file yang diharapkan:</strong><br>
                        • Baris pertama adalah header (No | Tanggal | Nama Produk | Jumlah | Harga Satuan)<br>
                        • Tanggal format: YYYY-MM-DD (contoh: 2026-02-20)<br>
                        • Nama Produk harus sesuai dengan data di sistem<br>
                    </small>
                </div>

                <div class="form-group">
                    <label for="jangan_update_stok">
                        <input type="checkbox" id="jangan_update_stok" name="jangan_update_stok" value="1">
                        Jangan update stok sama sekali (untuk data historis)
                    </label>
                </div>
            </div>
        </div>

        <!-- Loading Indicator -->
        <div id="loadingSpinner" style="display: none; text-align: center; padding: 20px;">
            <div class="spinner"></div>
            <p>Sedang memproses file...</p>
        </div>

        <!-- Preview Section -->
        <div id="previewSection" style="display: none;">
            <div class="form-card">
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title"><i data-lucide="eye"></i> Preview Data</h3>
                    </div>

                    <div id="validationStatus" style="margin-bottom: 15px;"></div>

                    <!-- Error Summary -->
                    <div id="errorSummary" style="display: none; margin-bottom: 15px;">
                        <div class="alert alert-warning">
                            <strong><i data-lucide="alert-triangle"></i> Ada Error pada baris berikut:</strong>
                            <div id="errorList" style="margin-top: 10px; font-size: 13px;"></div>
                        </div>
                    </div>

                    <!-- Valid Data Preview Table -->
                    <div id="tableSection" style="display: none;">
                        <h4 style="margin-bottom: 10px;">Data valid yang akan di-import:</h4>
                        <div class="table-wrapper">
                            <table class="preview-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Nama Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="previewTableBody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn-secondary" onclick="resetImport()">
                    <i data-lucide="undo"></i> Batal
                </button>
                <button type="button" class="btn-primary" id="confirmButton" onclick="confirmImport()" style="display: none;">
                    <i data-lucide="check"></i> Konfirmasi & Simpan
                </button>
            </div>
        </div>
    </div>

    <div class="form-group">
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary" style="margin-top: 20px;">
            <i data-lucide="arrow-left"></i> Kembali ke Daftar Penjualan
        </a>
    </div>

    <style>
        .file-upload-area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        .file-upload-area:hover {
            border-color: #4CAF50;
            background-color: #f0f8f0;
        }

        .file-upload-area.drag-over {
            border-color: #4CAF50;
            background-color: #e8f5e9;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.2);
        }

        .upload-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .upload-text {
            margin: 10px 0;
            font-weight: 500;
            color: #333;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #4CAF50;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .preview-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .preview-table th {
            background-color: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #ddd;
        }

        .preview-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }

        .preview-table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .table-wrapper {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .status-valid {
            color: #4CAF50;
            font-weight: 500;
        }

        .status-invalid {
            color: #d32f2f;
            font-weight: 500;
        }

        .btn-secondary {
            padding: 8px 16px;
            background-color: #999;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-secondary:hover {
            background-color: #777;
        }

        .btn-primary {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .btn-primary:disabled {
            background-color: #ddd;
            cursor: not-allowed;
        }

        .error-row {
            background-color: #ffebee;
            padding: 8px;
            margin: 5px 0;
            border-radius: 4px;
            font-size: 13px;
        }

        .error-row strong {
            color: #d32f2f;
        }
    </style>

    <script>
        let uploadedData = null;
        let validationResult = null;

        // Setup drag & drop
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');

        uploadArea.addEventListener('click', () => fileInput.click());

        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('drag-over');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('drag-over');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelect();
            }
        });

        fileInput.addEventListener('change', handleFileSelect);

        function handleFileSelect() {
            const file = fileInput.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            document.getElementById('loadingSpinner').style.display = 'block';
            document.getElementById('previewSection').style.display = 'none';

            fetch('{{ route("penjualan.uploadPreview") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('loadingSpinner').style.display = 'none';
                
                if (data.success) {
                    validationResult = data.data;
                    displayPreview();
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#e74c3c'
                    });
                }
            })
            .catch(error => {
                document.getElementById('loadingSpinner').style.display = 'none';
                Swal.fire({
                    title: 'Error',
                    text: 'Gagal upload file: ' + error.message,
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
            });
        }

        function displayPreview() {
            document.getElementById('previewSection').style.display = 'block';

            const { valid, errors, data, total_rows, valid_rows } = validationResult;

            // Display validation status
            const statusHtml = `
                <div style="padding: 12px; background-color: ${valid ? '#e8f5e9' : '#fff3e0'}; border-radius: 4px;">
                    <p style="margin: 0;">
                        Total baris: <strong>${total_rows}</strong> | 
                        Valid: <span class="status-valid">${valid_rows}</span> | 
                        Error: <span class="status-invalid">${total_rows - valid_rows}</span>
                    </p>
                </div>
            `;
            document.getElementById('validationStatus').innerHTML = statusHtml;

            // Display errors if any
            if (!valid && Object.keys(errors).length > 0) {
                let errorHtml = '';
                for (const [row, msgs] of Object.entries(errors)) {
                    errorHtml += `
                        <div class="error-row">
                            <strong>Baris ${row}:</strong> ${msgs.join(' | ')}
                        </div>
                    `;
                }
                document.getElementById('errorList').innerHTML = errorHtml;
                document.getElementById('errorSummary').style.display = 'block';
            } else {
                document.getElementById('errorSummary').style.display = 'none';
            }

            // Display valid data in table
            if (data.length > 0) {
                let tableHtml = '';
                data.forEach((item, index) => {
                    const formatCurrency = (value) => {
                        return new Intl.NumberFormat('id-ID', {
                            style: 'currency',
                            currency: 'IDR',
                            minimumFractionDigits: 0
                        }).format(value);
                    };

                    tableHtml += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.tanggal}</td>
                            <td>${item.produk.nama_produk}</td>
                            <td>${item.jumlah}</td>
                            <td>${formatCurrency(item.harga_satuan)}</td>
                            <td>${formatCurrency(item.subtotal)}</td>
                        </tr>
                    `;
                });
                document.getElementById('previewTableBody').innerHTML = tableHtml;
                document.getElementById('tableSection').style.display = 'block';

                // Show confirm button only if valid
                if (valid) {
                    document.getElementById('confirmButton').style.display = 'inline-block';
                } else {
                    document.getElementById('confirmButton').style.display = 'none';
                }
            } else {
                document.getElementById('tableSection').style.display = 'none';
                document.getElementById('confirmButton').style.display = 'none';
            }
        }

        function confirmImport() {
            if (!validationResult || !validationResult.valid) {
                Swal.fire({
                    title: 'Error',
                    text: 'Tidak ada data valid untuk disimpan',
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Import?',
                text: 'Apakah Anda yakin ingin menyimpan ' + validationResult.data.length + ' item penjualan?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#27ae60',
                cancelButtonColor: '#95a5a6',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('loadingSpinner').style.display = 'block';
                    document.getElementById('confirmButton').disabled = true;

                    fetch('{{ route("penjualan.saveImport") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            data: validationResult.data,
                            jangan_update_stok: document.getElementById('jangan_update_stok').checked
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('loadingSpinner').style.display = 'none';
                        document.getElementById('confirmButton').disabled = false;

                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#27ae60'
                            }).then(() => {
                                window.location.href = '{{ route("penjualan.index") }}';
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.message,
                                icon: 'error',
                                confirmButtonColor: '#e74c3c'
                            });
                        }
                    })
                    .catch(error => {
                        document.getElementById('loadingSpinner').style.display = 'none';
                        document.getElementById('confirmButton').disabled = false;
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal menyimpan data: ' + error.message,
                            icon: 'error',
                            confirmButtonColor: '#e74c3c'
                        });
                    });
                }
            });
        }

        function resetImport() {
            fileInput.value = '';
            document.getElementById('previewSection').style.display = 'none';
            validationResult = null;
        }
    </script>
@endsection
