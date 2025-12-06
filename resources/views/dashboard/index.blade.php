@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="font-weight: 800; color: #1e293b;">Dashboard</h2>
            <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}!</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card card-quick p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="muted mb-2"><i class="bi bi-box"></i> Total Produk</div>
                        <div class="h2 mb-0" style="font-weight: 700;">{{ $totalProducts }}</div>
                    </div>
                    <div class="card-icon">📦</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card card-quick p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="muted mb-2"><i class="bi bi-stack"></i> Total Stok</div>
                        <div class="h2 mb-0" style="font-weight: 700;">{{ $totalStock }}</div>
                    </div>
                    <div class="card-icon">📊</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card card-quick p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="muted mb-2"><i class="bi bi-arrow-left-right"></i> Total Mutasi</div>
                        <div class="h2 mb-0" style="font-weight: 700;">{{ $movementsCount }}</div>
                    </div>
                    <div class="card-icon">🔄</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card card-quick p-4" style="border-left: 4px solid #ef4444;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="muted mb-2"><i class="bi bi-exclamation-triangle"></i> Low Stock</div>
                        <div class="h2 mb-0" style="font-weight: 700; color: #ef4444;">{{ $lowStockCount ?? 0 }}</div>
                    </div>
                    <div class="card-icon warning">⚠️</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            @include('components.low-stock-alert', ['products' => $lowStockProducts])
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card p-4">
                <h5 class="mb-4" style="color: #1e293b; font-weight: 700;"><span style="font-size:1.05rem">📈</span> Tren Stok (7 hari)</h5>
                <div style="width:100%;height:350px;">
                    <canvas id="chartMovements" style="width:100%;height:100%;" ></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="border-bottom: 2px solid #e2e8f0; background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
                    <h5 class="mb-0" style="color: #1e293b; font-weight: 700;"><span style="font-size:1.05rem">📋</span> Stock Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-box"></i> Produk</th>
                                <th><i class="bi bi-arrow-left-right"></i> Tipe</th>
                                <th><i class="bi bi-hash"></i> Jumlah</th>
                                <th><i class="bi bi-person"></i> Pengguna</th>
                                <th><i class="bi bi-clock"></i> Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestMovements as $movement)
                                <tr>
                                    <td><strong>{{ $movement->product->name }}</strong></td>
                                    <td>
                                        @if ($movement->type == 'in')
                                            <span class="badge bg-success"><i class="bi bi-arrow-up"></i> Masuk</span>
                                        @else
                                            <span class="badge bg-warning"><i class="bi bi-arrow-down"></i> Keluar</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $movement->quantity }}</strong></td>
                                    <td>{{ $movement->user->name }}</td>
                                    <td><small class="text-muted">{{ $movement->created_at->diffForHumans() }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = {!! json_encode($labels) !!};
        const inData = {!! json_encode($inData) !!};
        const outData = {!! json_encode($outData) !!};

        const ctx = document.getElementById('chartMovements').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { 
                        label: 'Stock Masuk', 
                        data: inData, 
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: '#10b981',
                        borderWidth: 1,
                        borderRadius: 6
                    },
                    { 
                        label: 'Stock Keluar', 
                        data: outData, 
                        backgroundColor: 'rgba(245, 158, 11, 0.8)',
                        borderColor: '#f59e0b',
                        borderWidth: 1,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: { size: 12, weight: '600' }
                        }
                    } 
                },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>

@endsection
