@extends('layouts.app')

@section('content')
    <h3>Edit User</h3>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (kosongkan jika tidak ingin mengganti)</label>
            <input name="password" type="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input name="password_confirmation" type="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="kasir" {{ $user->role==='kasir' ? 'selected' : '' }}>Kasir</option>
                <option value="gudang" {{ $user->role==='gudang' ? 'selected' : '' }}>Gudang</option>
                <option value="admin" {{ $user->role==='admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
