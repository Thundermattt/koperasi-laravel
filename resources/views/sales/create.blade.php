@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Sales</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="tgl_sales">Tanggal Sales</label>
            <input type="date" name="tgl_sales" id="tgl_sales" class="form-control" value="{{ old('tgl_sales') }}" required>
        </div>
        <div class="mb-3">
            <label for="id_customer">Customer</label>
            <select name="id_customer" id="id_customer" class="form-select" required>
                <option value="">-- Pilih Customer --</option>
                @foreach($customers as $cust)
                    <option value="{{ $cust->id_customer }}" {{ old('id_customer') == $cust->id_customer ? 'selected' : '' }}>
                        {{ $cust->nama_customer }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="do_number">DO Number</label>
            <input type="text" name="do_number" id="do_number" class="form-control" value="{{ old('do_number') }}">
        </div>
        <div class="mb-3">
            <label for="status">Status</label>
            <input type="text" name="status" id="status" class="form-control" value="{{ old('status') }}" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
