@extends('layouts.app')

@section('content')
<style>
    .form-card {
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 20px;
    }

    .form-card .card-body {
        padding: 30px;
    }

    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control, .input-group-text {
        border-radius: 6px;
        border: 1px solid #e0e0e0;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #FAC900;
        box-shadow: 0 0 0 0.2rem rgba(250, 201, 0, 0.25);
    }

    .input-group-text {
        background-color: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
    }

    .btn {
        border-radius: 6px;
        font-weight: 600;
        padding: 8px 20px;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-simpan {
        background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
        color: #2c3e50;
        padding: 12px 28px;
    }

    .btn-simpan:hover {
        background: linear-gradient(135deg, #f5b800 0%, #FAC900 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(250, 201, 0, 0.4);
        color: #2c3e50;
        text-decoration: none;
    }

    .btn-kembali {
        background-color: #7f8c8d;
        color: white;
        padding: 12px 28px;
    }

    .btn-kembali:hover {
        background-color: #5a6c6d;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(127, 140, 141, 0.4);
        text-decoration: none;
        color: white;
    }

    .mb-3 {
        margin-bottom: 20px;
    }

    h3 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .button-container {
        display: flex;
        gap: 20px;
        margin-top: 30px;
    }
</style>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Edit Produk</h3>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <form action="{{ route('produk.update', $produk->id) }}" method="POST" style="max-width: 600px;">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_produk" class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $produk->nama_produk) }}" required placeholder="Masukkan nama produk">
                    @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="warna" class="form-label">Warna</label>
                    <input type="text" name="warna" id="warna" class="form-control @error('warna') is-invalid @enderror" value="{{ old('warna', $produk->warna) }}" placeholder="Masukkan warna produk (opsional)">
                    @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" id="harga" step="1" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $produk->harga) }}" required placeholder="0">
                        </div>
                        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $produk->stok) }}" required placeholder="0">
                        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" name="satuan" id="satuan" class="form-control @error('satuan') is-invalid @enderror" value="{{ old('satuan', $produk->satuan) }}" required placeholder="pcs">
                    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="button-container">
                    <a href="{{ route('produk.index') }}" class="btn btn-kembali"><i data-lucide="arrow-left"></i> Kembali</a>
                    <button type="submit" class="btn btn-simpan"><i data-lucide="save"></i> Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection