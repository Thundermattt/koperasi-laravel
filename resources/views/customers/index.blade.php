@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Daftar Customer</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('customers.create') }}" class="btn btn-success mb-3">+ Add Customer</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telp</th>
                <th>Fax</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $c)
            <tr>
                <td>{{ $c->id_customer }}</td>
                <td>{{ $c->nama_customer }}</td>
                <td>{{ $c->alamat }}</td>
                <td>{{ $c->telp }}</td>
                <td>{{ $c->fax }}</td>
                <td>{{ $c->email }}</td>
                <td>
                    <a href="{{ route('customers.edit', $c->id_customer) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('customers.destroy', $c->id_customer) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
