@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Transaction Report</h2>
    <a href="{{ route('transactions.report.pdf') }}" class="btn btn-danger mb-3">Download PDF</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        @foreach($transactions as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $t->item->nama_item ?? '-' }}</td>
                <td>{{ $t->quantity }}</td>
                <td>{{ number_format($t->price, 2) }}</td>
                <td>{{ number_format($t->amount, 2) }}</td>
                <td>{{ $t->created_at->format('d/m/Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
