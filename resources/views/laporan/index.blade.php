@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Laporan Transaksi</h2>
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 mb-3">
        <div class="col-md-4">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-4 align-self-end">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a href="{{ route('laporan.cetak', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Sales</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $t->tanggal }}</td>
                <td>{{ $t->customer->nama_customer }}</td>
                <td>{{ $t->sales->nama_sales }}</td>
                <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
