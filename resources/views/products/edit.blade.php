@extends('layouts.app')

@section('content')
    <h3>Edit Produk</h3>

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Kode Produk (SKU)</label>
            <input class="form-control" value="{{ $product->sku }}" disabled style="background-color: #e9ecef;">
            <small class="text-muted">SKU tidak bisa diubah setelah produk dibuat</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Barcode</label>
            <div class="input-group">
                <input name="barcode" id="barcode" class="form-control" value="{{ old('barcode', $product->barcode) }}">
                <button type="button" class="btn btn-secondary" onclick="generateBarcode()">Generate</button>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $product->price) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-select">
                <option value="">-- Pilih Kategori --</option>
                <option value="Umum" {{ old('category', $product->category) == 'Umum' ? 'selected' : '' }}>Umum</option>
                <option value="Elektronik" {{ old('category', $product->category) == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                <option value="Makanan" {{ old('category', $product->category) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="Minuman" {{ old('category', $product->category) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="Alat Tulis" {{ old('category', $product->category) == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                <option value="Kebersihan" {{ old('category', $product->category) == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                <option value="Kesehatan" {{ old('category', $product->category) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                <option value="Sparepart" {{ old('category', $product->category) == 'Sparepart' ? 'selected' : '' }}>Sparepart</option>
                <option value="Lainnya" {{ old('category', $product->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock Awal</label>
            <input name="stock" type="number" class="form-control" value="{{ old('stock', $product->stock) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Satuan</label>
            <select name="unit" class="form-select">
                <option value="">-- Pilih Satuan --</option>
                <option value="pcs" {{ old('unit', $product->unit) == 'pcs' ? 'selected' : '' }}>Pcs (Pieces)</option>
                <option value="box" {{ old('unit', $product->unit) == 'box' ? 'selected' : '' }}>Box</option>
                <option value="dus" {{ old('unit', $product->unit) == 'dus' ? 'selected' : '' }}>Dus</option>
                <option value="pak" {{ old('unit', $product->unit) == 'pak' ? 'selected' : '' }}>Pak</option>
                <option value="rim" {{ old('unit', $product->unit) == 'rim' ? 'selected' : '' }}>Rim</option>
                <option value="meter" {{ old('unit', $product->unit) == 'meter' ? 'selected' : '' }}>Meter</option>
                <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                <option value="gram" {{ old('unit', $product->unit) == 'gram' ? 'selected' : '' }}>Gram</option>
                <option value="liter" {{ old('unit', $product->unit) == 'liter' ? 'selected' : '' }}>Liter</option>
                <option value="ml" {{ old('unit', $product->unit) == 'ml' ? 'selected' : '' }}>Ml (Mililiter)</option>
                <option value="set" {{ old('unit', $product->unit) == 'set' ? 'selected' : '' }}>Set</option>
                <option value="lusin" {{ old('unit', $product->unit) == 'lusin' ? 'selected' : '' }}>Lusin</option>
                <option value="batang" {{ old('unit', $product->unit) == 'batang' ? 'selected' : '' }}>Batang</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Low Stock Threshold (peringatan jika stok &le; nilai ini)</label>
            <input name="low_stock_threshold" type="number" class="form-control" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 0) }}" min="0">
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
@endsection
