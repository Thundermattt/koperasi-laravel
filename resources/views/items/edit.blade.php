@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Item</h3>
    <form action="{{ route('items.update', $item->id_item) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Item</label>
            <input type="text" name="nama_item" value="{{ $item->nama_item }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>UOM</label>
            <input type="text" name="uom" value="{{ $item->uom }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" value="{{ $item->harga_beli }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" value="{{ $item->harga_jual }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
