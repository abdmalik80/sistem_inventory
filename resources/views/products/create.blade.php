@extends('layouts.app')

@section('content')
    <h3>Tambah Produk</h3>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input name="name" id="productName" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kode Produk (SKU)</label>
            <input id="skuPreview" class="form-control" disabled style="background-color: #e9ecef;">
            <small class="text-muted">Akan dibuat otomatis berdasarkan 3 huruf nama produk</small>
        </div>
        <div class="mb-3">
            <label class="form-label">Barcode</label>
            <div class="input-group">
                <input name="barcode" id="barcode" class="form-control" value="{{ old('barcode') }}">
                <button type="button" class="btn btn-secondary" onclick="generateBarcode()">Generate</button>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', 0) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-select">
                <option value="">-- Pilih Kategori --</option>
                <option value="Umum" {{ old('category') == 'Umum' ? 'selected' : '' }}>Umum</option>
                <option value="Elektronik" {{ old('category') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                <option value="Makanan" {{ old('category') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="Minuman" {{ old('category') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="Alat Tulis" {{ old('category') == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                <option value="Kebersihan" {{ old('category') == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                <option value="Kesehatan" {{ old('category') == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                <option value="Sparepart" {{ old('category') == 'Sparepart' ? 'selected' : '' }}>Sparepart</option>
                <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock Awal</label>
            <input name="stock" type="number" class="form-control" value="{{ old('stock', 0) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Satuan</label>
            <select name="unit" class="form-select">
                <option value="">-- Pilih Satuan --</option>
                <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pcs (Pieces)</option>
                <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box</option>
                <option value="dus" {{ old('unit') == 'dus' ? 'selected' : '' }}>Dus</option>
                <option value="pak" {{ old('unit') == 'pak' ? 'selected' : '' }}>Pak</option>
                <option value="rim" {{ old('unit') == 'rim' ? 'selected' : '' }}>Rim</option>
                <option value="meter" {{ old('unit') == 'meter' ? 'selected' : '' }}>Meter</option>
                <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                <option value="gram" {{ old('unit') == 'gram' ? 'selected' : '' }}>Gram</option>
                <option value="liter" {{ old('unit') == 'liter' ? 'selected' : '' }}>Liter</option>
                <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Ml (Mililiter)</option>
                <option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>Set</option>
                <option value="lusin" {{ old('unit') == 'lusin' ? 'selected' : '' }}>Lusin</option>
                <option value="batang" {{ old('unit') == 'batang' ? 'selected' : '' }}>Batang</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Low Stock Threshold (peringatan jika stok &le; nilai ini)</label>
            <input name="low_stock_threshold" type="number" class="form-control" value="{{ old('low_stock_threshold', 0) }}" min="0">
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
@endsection

@push('scripts')
<script>
    function generateBarcode() {
        document.getElementById('barcode').value = Math.random().toString().slice(2,15);
    }

    // Preview SKU berdasarkan nama produk
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('productName');
        const skuPreview = document.getElementById('skuPreview');
        
        nameInput.addEventListener('input', function() {
            if (this.value.length >= 3) {
                // Ambil 3 huruf depan (uppercase)
                const prefix = this.value.substring(0, 3).toUpperCase();
                // Format preview
                skuPreview.value = prefix + '0001 (format otomatis)';
            } else {
                skuPreview.value = '';
            }
        });
    });
</script>
@endpush
