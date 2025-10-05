@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Data Sales</h3>
    <a href="{{ route('sales.create') }}" class="btn btn-success mb-3">+ Add Sales</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>DO Number</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $s)
                <tr>
                    <td>{{ $s->id_sales }}</td>
                    <td>{{ $s->tgl_sales }}</td>
                    <td>{{ $s->customer->nama_customer }}</td>
                    <td>{{ $s->do_number }}</td>
                    <td>{{ $s->status }}</td>
                    <td>
                        <a href="{{ route('sales.edit', $s->id_sales) }}" class="btn btn-warning btn-sm">Update</a>

                        <form action="{{ route('sales.destroy', $s->id_sales) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
