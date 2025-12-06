@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Detail Produk</h3>
        <div>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Edit Produk</a>
            <a href="{{ route('products.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>{{ $product->name }}</h5>
                <p class="muted">SKU: {{ $product->sku ?? '-' }} | Kategori: {{ $product->category ?? '-' }} | Satuan: {{ $product->unit ?? '-' }}</p>
                <hr>
                <p><strong>Deskripsi:</strong><br>{{ $product->description ? nl2br(e($product->description)) : '-' }}</p>
                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($product->price,2,',','.') }}</p>
                <p><strong>Low Stock Threshold:</strong> {{ $product->low_stock_threshold ?? 0 }}</p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card p-3">
                <h5>Riwayat Mutasi</h5>
                <table class="table table-sm">
                    <thead><tr><th>Tanggal</th><th>Tipe</th><th>Qty</th><th>User</th><th>Note</th></tr></thead>
                    <tbody>
                    @foreach($movements as $m)
                        <tr>
                            <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if($m->type === 'in')
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-warning text-dark">Keluar</span>
                                @endif
                            </td>
                            <td>{{ $m->quantity }}</td>
                            <td>{{ $m->user->name ?? '—' }}</td>
                            <td>{{ $m->note }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                {{ $movements->links() }}
            </div>
        </div>
    </div>

@endsection
