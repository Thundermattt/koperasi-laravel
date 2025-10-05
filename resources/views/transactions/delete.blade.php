@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Hapus Transaksi</h2>
    <p>Apakah Anda yakin ingin menghapus transaksi ini?</p>

    <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
