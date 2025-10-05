@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Kelola Akun</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Tambah User</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->id_user }}</td>
                <td>{{ $user->nama_user }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ ucfirst($user->level) }}</td>
                <td>
                    {{-- Edit --}}
                    <a href="{{ route('users.edit', $user->id_user) }}" 
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    {{-- Hapus --}}
                    <form action="{{ route('users.destroy', $user->id_user) }}" 
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin menghapus user ini?')" 
                                class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Tidak ada user</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
