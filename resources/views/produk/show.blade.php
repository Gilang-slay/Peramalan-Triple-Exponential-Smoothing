@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Produk</h3>

    <div class="card mb-3" style="max-width:700px">
        <div class="card-body">
            <h4 class="card-title">{{ $produk->nama_produk }}</h4>

            <p class="mb-2"><strong>Harga:</strong> Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
            <p class="mb-2"><strong>Stok:</strong> <span class="badge bg-success">{{ $produk->stok }}</span> {{ $produk->satuan }}</p>

            <p class="text-muted small">Terakhir update: {{ $produk->updated_at ? $produk->updated_at->format('Y-m-d') : '-' }}</p>
        </div>
    </div>

    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning">Edit</a>

    <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus produk ini?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Hapus</button>
    </form>

    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection