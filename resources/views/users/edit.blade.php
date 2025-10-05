@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit User</h1>
    <form action="{{ route('users.update', $user->id_user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama User</label>
            <input type="text" name="nama_user" class="form-control" value="{{ $user->nama_user }}" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
        </div>
        <div class="mb-3">
            <label>Password (Kosongkan jika tidak ingin diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Level</label>
            <select name="level" class="form-control" required>
                <option value="manager" {{ $user->level == 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="petugas" {{ $user->level == 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
