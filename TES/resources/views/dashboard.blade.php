@extends('layouts.app')

@php
function tgl_indo($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember',
    ];
    $pecahkan = explode('-', $tanggal);

    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun

    return $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
}
@endphp

@section('content')
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #FAC900 0%, #f5b800 100%);
            color: #2c3e50;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(250, 201, 0, 0.2);
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .dashboard-header h1 {
            font-weight: 700;
            margin: 10px 0;
        }

        .dashboard-header p {
            opacity: 0.9;
            margin: 0;
        }

        .welcome-section {
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .welcome-section h2 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0 0 20px 0;
        }

        .welcome-section p {
            color: #7f8c8d;
            font-size: 16px;
            line-height: 1.6;
        }

        .welcome-section .company-name {
            color: #FAC900;
            font-weight: 700;
        }

        .stats-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 5px solid #FAC900;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .stats-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .stats-label {
            font-size: 14px;
            color: #7f8c8d;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .stats-value {
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
            margin: 10px 0;
        }

        @media (max-width: 768px) {
            .dashboard-header {
                padding: 20px;
                margin: 0 15px 30px 15px;
            }

            .dashboard-header h1 {
                font-size: 24px;
            }

            .welcome-section {
                padding: 25px;
                margin: 0 15px 30px 15px;
            }

            .welcome-section h2 {
                font-size: 22px;
            }
        }
    </style>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1><i data-lucide="target"></i> Selamat Datang</h1>
        <p>Hypo Studio - Sistem Peramalan Penjualan Kaos</p>
    </div>

    <!-- Welcome Section -->
    <div class="welcome-section">
        <h2>Halo 
            @if(auth()->user()->role === 'admin')
                Admin
            @elseif(auth()->user()->role === 'manager')
                Manajer
            @elseif(auth()->user()->role === 'pemilik_toko')
                Pemilik Toko
            @else
                {{ auth()->user()->nama }}
            @endif
            ! <i data-lucide="hand"></i>
        </h2>
        <p>
            Anda login sebagai 
            @if(auth()->user()->role === 'admin')
                <strong>Administrator</strong>
            @elseif(auth()->user()->role === 'manager')
                <strong>Manajer</strong>
            @elseif(auth()->user()->role === 'pemilik_toko')
                <strong>Pemilik Toko</strong>
            @else
                <strong>Bagian Penjualan</strong>
            @endif
        </p>
        <p style="margin-top: 20px; font-size: 14px; color: #95a5a6;">
            Selamat datang di Hypo Studio. Sistem ini dirancang untuk membantu Anda dalam mengelola dan memprediksi penjualan kaos dengan akurat.
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="row mt-5">
        <div class="col-md-4 col-sm-6">
            <div class="stats-card">
                <div class="stats-icon"><i data-lucide="package"></i></div>
                <div class="stats-label">Jumlah Produk</div>
                <div class="stats-value">{{ $jumlah_produk }}</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stats-card">
                <div class="stats-icon"><i data-lucide="trending-up"></i></div>
                <div class="stats-label">Penjualan Bulan Ini</div>
                <div class="stats-value">Rp {{ number_format($penjualan_bulan_ini, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="stats-card">
                <div class="stats-icon"><i data-lucide="banknote"></i></div>
                <div class="stats-label">Total Penjualan Keseluruhan</div>
                <div class="stats-value">Rp {{ number_format($total_penjualan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script></script>
@endsection
