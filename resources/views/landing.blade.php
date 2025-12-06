@extends('layouts.app')

@section('content')
<style>
    /* Standardize feature icons size in landing cards */
    .feature-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.0rem; /* fix width */
        height: 2.0rem; /* fix height */
        font-size: 1.15rem; /* icon size */
        line-height: 1;
        margin-right: 0.6rem;
        border-radius: 0.35rem;
        background: rgba(59, 130, 246, 0.04);
        color: inherit;
    }

    /* Ensure card title aligns icon + text nicely */
    .card-title { display: flex; align-items: center; gap: .5rem; }

    /* Feature cards equal height */
    .feature-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 140px; /* fixed minimum height to match all cards */
    }

    @media (max-width: 767px) {
        .feature-card { min-height: 120px; }
    }
</style>
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold mb-4">Sistem Inventory</h1>
            <p class="lead mb-4">Kelola stok produk, pergerakan stok masuk-keluar, dan laporan dengan mudah dan cepat.</p>
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card p-3 border-0 shadow-sm feature-card">
                        <h6 class="card-title"><i class="bi bi-box-seam feature-icon"></i> Manajemen Produk</h6>
                        <p class="card-text small">Tambah, edit, dan kelola data produk dengan informasi lengkap.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card p-3 border-0 shadow-sm feature-card">
                        <h6 class="card-title"><i class="bi bi-arrow-left-right feature-icon"></i> Pergerakan Stok</h6>
                        <p class="card-text small">Catat stok masuk dan keluar dengan barcode scanner.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card p-3 border-0 shadow-sm feature-card">
                        <h6 class="card-title"><i class="bi bi-file-earmark-text feature-icon"></i> Laporan</h6>
                        <p class="card-text small">Lihat laporan stok, mutasi, dan analisis inventori.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card p-3 border-0 shadow-sm feature-card">
                        <h6 class="card-title"><i class="bi bi-qr-code feature-icon"></i> Label QR</h6>
                        <p class="card-text small">Cetak label QR untuk setiap produk.</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="#" class="btn btn-outline-primary btn-lg" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Daftar</a>
                @endauth
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-lg p-5 text-center">
                <i class="bi bi-building display-1 text-primary mb-3"></i>
                <h3 class="mb-3">Selamat Datang</h3>
                <p class="text-muted mb-4">Sistem manajemen inventory yang mudah digunakan untuk bisnis Anda.</p>
                <div class="alert alert-info mb-0">
                    <small><strong>Demo:</strong> Login dengan akun yang telah didaftarkan untuk mengakses fitur lengkap.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
