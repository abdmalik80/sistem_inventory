@extends('layouts.app')

@section('content')
   <h2 class="mb-1" style="font-weight: 800; color: #1e293b;">Ringkasan Stok</h2>

    <table class="table table-sm">
        <thead>
        <tr>
            <th>Produk</th>
            <th>Tanggal</th>
            <th>Stok Awal</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Stok Akhir</th>
        </tr>
        </thead>
        <tbody>
        @foreach($stats as $s)
            <tr>
                <td>{{ $s->product->name }}</td>
                <td>{{ $s->last_date ? \Carbon\Carbon::parse($s->last_date)->format('Y-m-d') : '-' }}</td>
                <td>{{ $s->stock_awal }}</td>
                <td>{{ $s->masuk }}</td>
                <td>{{ $s->keluar }}</td>
                <td>{{ $s->stock_akhir }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
