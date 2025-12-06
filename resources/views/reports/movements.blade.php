@extends('layouts.app')

@section('content')
    <h3>Laporan Mutasi</h3>

    <form class="row mb-3">
        <div class="col-md-3">
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>
        <div class="col-md-3">
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>

    <table class="table table-sm">
        <thead><tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>User</th><th>Note</th></tr></thead>
        <tbody>
        @foreach($movements as $m)
            <tr>
                <td>{{ $m->created_at }}</td>
                <td>{{ $m->product->name }}</td>
                <td>{{ $m->type }}</td>
                <td>{{ $m->quantity }}</td>
                <td>{{ $m->user->name }}</td>
                <td>{{ $m->note }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $movements->links() }}
@endsection
