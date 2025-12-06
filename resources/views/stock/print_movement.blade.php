@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card p-4 text-center">
        <h4>Cetak Mutasi Stok</h4>
        <div class="mb-2">Produk: <strong>{{ $movement->product->name }}</strong></div>
        <div class="mb-2">SKU: {{ $movement->product->sku }}</div>
        <div class="mb-2">Tipe: <strong>{{ $movement->type == 'in' ? 'Masuk' : 'Keluar' }}</strong></div>
        <div class="mb-2">Jumlah: <strong>{{ $movement->quantity }}</strong></div>
        <div class="mb-2">Deskripsi: {{ $movement->note }}</div>
        <div class="mb-2">Pengguna: {{ $movement->user->name ?? '—' }}</div>
        <div class="mb-2">Waktu: {{ $movement->created_at->format('Y-m-d H:i') }}</div>
        <svg id="barcode"></svg>
    </div>
    <button class="btn btn-primary mt-3" onclick="window.print()">Cetak</button>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        JsBarcode("#barcode", "{{ $movement->product->barcode }}", {
            format: "CODE128",
            width: 2,
            height: 60,
            displayValue: true
        });
    });
</script>
@endpush
