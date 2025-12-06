@extends('layouts.app')

@section('content')
    <h3>Tambah Pergerakan Stok</h3>

    <form action="{{ route('stock.out.store') }}" method="POST">
        @csrf
        <input type="hidden" name="barcode" id="barcodeHidden">
        <div class="mb-3">
            <label class="form-label">Scan Barcode / Ketik Kode Produk</label>
            <input type="text" id="barcodeInput" class="form-control mb-2" placeholder="Scan barcode atau ketik kode produk...">
            <label class="form-label">Produk</label>
            <select name="product_id" id="productSelect" class="form-select" required>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" data-barcode="{{ $p->barcode }}" data-sku="{{ $p->sku }}">{{ $p->name }} ({{ $p->sku }}) - stock: {{ $p->stock }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipe Pergerakan</label>
            <input type="text" class="form-control" value="Keluar" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input name="quantity" type="number" class="form-control" value="1" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="note" class="form-control" rows="3" placeholder="Deskripsi (opsional)"></textarea>
        </div>
        <button class="btn btn-warning">Simpan</button>
        <a href="{{ route('stock.index') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
    <script>
        document.getElementById('barcodeInput').addEventListener('change', function() {
            var val = this.value.trim();
            var select = document.getElementById('productSelect');
            var found = false;
            for (var i = 0; i < select.options.length; i++) {
                if (select.options[i].getAttribute('data-barcode') === val || select.options[i].getAttribute('data-sku') === val) {
                    select.selectedIndex = i;
                    found = true;
                    break;
                }
            }
            document.getElementById('barcodeHidden').value = val;
            if (!found && val) {
                alert('Produk dengan barcode/kode tersebut tidak ditemukan!');
            }
        });
    </script>
@endsection
