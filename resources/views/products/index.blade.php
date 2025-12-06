@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1" style="font-weight: 800; color: #1e293b;">Daftar Produk</h2>
            <p class="text-muted mb-0">Kelola semua produk inventory Anda</p>
        </div>
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card card-quick p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="muted mb-2"><i class="bi bi-box-seam"></i> Total Produk</div>
                        <div class="h3 mb-0" style="font-weight: 700;">{{ $totalProducts ?? 0 }}</div>
                    </div>
                    <div class="card-icon">📦</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-quick p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="muted mb-2"><i class="bi bi-stack"></i> Total Stock</div>
                        <div class="h3 mb-0" style="font-weight: 700;">{{ $totalStock ?? 0 }}</div>
                    </div>
                    <div class="card-icon">📊</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="border-bottom: 2px solid #e2e8f0; background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
            <h5 class="mb-0" style="color: #1e293b; font-weight: 700;"><span style="font-size:1.05rem">📋</span> Daftar Produk</h5>
        </div>
        <div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead>
        <tr>
            <th><i class="bi bi-barcode"></i> Kode</th>
            <th><i class="bi bi-box"></i> Nama</th>
            <th><i class="bi bi-tag"></i> Kategori</th>
            <th><i class="bi bi-rulers"></i> Satuan</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Nilai Stok</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($products as $p)
            <tr>
                <td><span class="badge bg-light text-dark">{{ $p->sku ?? '-' }}</span></td>
                <td><strong>{{ $p->name }}</strong></td>
                <td><span class="badge bg-secondary">{{ $p->category ?? '-' }}</span></td>
                <td>{{ $p->unit ?? '-' }}</td>
                <td>Rp {{ number_format($p->price,2,',','.') }}</td>
                <td>
                    <strong>{{ $p->stock }}</strong>
                    @if(($p->low_stock_threshold ?? 0) > 0 && $p->stock <= ($p->low_stock_threshold ?? 0))
                        <span class="badge bg-danger ms-2">Low</span>
                    @endif
                </td>
                <td>Rp {{ number_format(($p->stock * $p->price),2,',','.') }}</td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('products.show', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Detail</a>
                        <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
                        <a href="{{ route('products.label_qr', $p) }}" class="btn btn-sm btn-outline-success" target="_blank"><i class="bi bi-qr-code"></i> QR</a>
                        <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger btn-delete"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
@endsection
