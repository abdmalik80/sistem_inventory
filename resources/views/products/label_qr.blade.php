@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4>Cetak Label QR Produk</h4>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <h5 class="mb-2">Label Produk</h5>
                <div class="mb-2"><strong>Kode Produk:</strong> {{ $product->sku }}</div>
                <div class="mb-2"><strong>Nama Produk:</strong> {{ $product->name }}</div>
                <div class="mb-2"><strong>Kategori:</strong> {{ $product->category }}</div>
                <div class="mb-2"><strong>Harga:</strong> Rp {{ number_format($product->price,2,',','.') }}</div>
                <div class="mb-2">QR Code:</div>
                <canvas id="qrcode" style="display:block;margin:0 auto;"></canvas>
            </div>
            <div class="mt-3 d-flex gap-1 justify-content-center">
                <button class="btn btn-primary btn-sm" onclick="window.print()">Cetak</button>
                <button class="btn btn-success btn-sm" id="downloadBtn">Unduh</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrious/dist/qrious.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var qr = new QRious({
            element: document.getElementById('qrcode'),
            value: `Kode: {{ $product->sku }} | Nama: {{ $product->name }} | Kategori: {{ $product->category }} | Harga: Rp {{ number_format($product->price,2,',','.') }}`,
            size: 180,
            background: 'white',
            foreground: 'black',
            level: 'H'
        });
        document.getElementById('downloadBtn').onclick = function() {
            var link = document.createElement('a');
            link.download = 'label-qr-{{ $product->sku }}.png';
            link.href = qr.toDataURL();
            link.click();
        };
    });
</script>
@endpush

<!-- File ini dihapus, fitur cetak label QR produk sudah tidak tersedia -->
