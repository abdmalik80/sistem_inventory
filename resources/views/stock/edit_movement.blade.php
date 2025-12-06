@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4>Edit Mutasi Stok</h4>
    <form action="{{ route('stock.movement.update', $movement->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Produk</label>
            <select name="product_id" class="form-select" required>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ $movement->product_id == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->sku }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input name="quantity" type="number" class="form-control" value="{{ $movement->quantity }}" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input name="note" class="form-control" value="{{ $movement->note }}">
        </div>
        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('stock.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
