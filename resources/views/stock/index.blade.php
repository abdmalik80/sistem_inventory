@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2 class="mb-1" style="font-weight: 800; color: #1e293b;">Pergerakan stock</h2>
        <div>
            <a href="{{ route('stock.in') }}" class="btn btn-success">Stock Masuk</a>
            <a href="{{ route('stock.out') }}" class="btn btn-warning">Stock Keluar</a>
        </div>
    </div>

    <table class="table table-sm">
        <thead>
        <tr>
              <th>Produk</th>
              <th>Tipe</th>
              <th>Jumlah</th>
              <th>Deskripsi</th>
              <th>Pengguna</th>
              <th>Waktu</th>
              <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @foreach($movements as $m)
                <tr>
                    <td>{{ $m->product->name }}</td>
                    <td>
                        @if($m->type === 'in')
                            <span class="badge bg-success">Masuk</span>
                        @else
                            <span class="badge bg-warning text-dark">Keluar</span>
                        @endif
                    </td>
                    <td>{{ $m->quantity }}</td>
                    <td>{{ $m->note }}</td>
                    <td>{{ $m->user->name ?? '—' }}</td>
                    <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('stock.movement.edit', $m->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <a href="{{ route('stock.movement.print', $m->id) }}" class="btn btn-sm btn-secondary" target="_blank">Cetak</a>
                        <form action="{{ route('stock.movement.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Yakin hapus mutasi ini?')" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
        @endforeach
        </tbody>
    </table>

    {{ $movements->links() }}
@endsection
