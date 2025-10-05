@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Data Item</h3>
    <a href="{{ route('items.create') }}" class="btn btn-success mb-3">+ Add Item</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama Item</th>
                <th>UOM</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr>
                <td>{{ $item->nama_item }}</td>
                <td>{{ $item->uom }}</td>
                <td>{{ $item->harga_beli }}</td>
                <td>{{ $item->harga_jual }}</td>
                <td>
                    <a href="{{ route('items.edit', $item->id_item) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('items.destroy', $item->id_item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus item?')">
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
