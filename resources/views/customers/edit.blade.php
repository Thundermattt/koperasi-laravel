@extends('layouts.app')

@section('content')
<h2 class="mb-3">Edit Customer</h2>

<form method="POST" action="{{ route('customers.update', $customer->id_customer) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Nama Customer</label>
        <input type="text" name="nama_customer" class="form-control" value="{{ $customer->nama_customer }}" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control">{{ $customer->alamat }}</textarea>
    </div>
    <div class="mb-3">
        <label>No. Telp</label>
        <input type="text" name="telp" class="form-control" value="{{ $customer->telp }}">
    </div>
    <div class="mb-3">
        <label>Fax</label>
        <input type="text" name="fax" class="form-control" value="{{ $customer->fax }}">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $customer->email }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
