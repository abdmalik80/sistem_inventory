@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4>Cetak Label Produk</h4>
        <div class="row">
            <div class="col-md-6">
                <div class="card p-4 text-center">
                    <h5 class="mb-2">Label Produk</h5>
                    <div class="mb-2"><strong>Kode Produk:</strong> {{ $product->sku }}</div>
                    <div class="mb-2"><strong>Kategori:</strong> {{ $product->category }}</div>
                    <div class="mb-2"><strong>Nama Produk:</strong> {{ $product->name }}</div>
                    <div class="mb-2"><strong>Harga:</strong> Rp {{ number_format($product->price,2,',','.') }}</div>
                    <div class="mb-2"><strong>Barcode:</strong> {{ $product->barcode ?: '1234567890123' }}</div>
                    <div class="mb-2">Barcode untuk Scan:</div>
                    <svg id="barcode_scan"></svg>
                    <div class="mb-2">Barcode untuk Label:</div>
                    <svg id="barcode"></svg>
                </div>
                <button class="btn btn-primary mt-3" onclick="window.print()">Cetak Label</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        JsBarcode("#barcode_scan", "{{ $product->barcode ?: '1234567890123' }}", {
            format: "CODE128",
            width: 3,
            height: 80,
            displayValue: false
        });
        JsBarcode("#barcode", "{{ $product->barcode ?: '1234567890123' }}", {
            format: "CODE128",
            width: 2,
            height: 60,
            displayValue: true
        });
    });
</script>
@endpush
