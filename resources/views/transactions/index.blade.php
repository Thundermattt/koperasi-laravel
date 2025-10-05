@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Transactions</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary mb-3">Add Transaction</a>
    <a href="{{ route('transactions.report.pdf') }}" class="btn btn-danger mb-3">Download PDF</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->id_transaction }}</td>
                <td>{{ $transaction->item->nama_item ?? '-' }}</td>
                <td>{{ $transaction->quantity }}</td>
                <td>{{ number_format($transaction->price, 2) }}</td>
                <td>{{ number_format($transaction->amount, 2) }}</td>
                <td>
                    <a href="{{ route('transactions.edit', $transaction->id_transaction) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('transactions.destroy', $transaction->id_transaction) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this transaction?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">No transactions found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
