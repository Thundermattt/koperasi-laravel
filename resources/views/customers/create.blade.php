@extends('layouts.app')

@section('content')
<h2 class="mb-3">Tambah Customer</h2>

<form method="POST" action="{{ route('customers.store') }}">
    @csrf
    <div class="mb-3">
        <label>Nama Customer</label>
        <input type="text" name="nama_customer" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>No. Telp</label>
        <input type="text" name="telp" class="form-control">
    </div>
    <div class="mb-3">
        <label>Fax</label>
        <input type="text" name="fax" class="form-control">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
