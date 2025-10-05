@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Transaction</h2>

    <form action="{{ route('transactions.update', $transaction->id_transaction) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Item</label>
            <select name="id_item" class="form-control" required>
                @foreach($items as $item)
                    <option value="{{ $item->id_item }}" {{ $item->id_item == $transaction->id_item ? 'selected' : '' }}>
                        {{ $item->nama_item }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ $transaction->quantity }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ $transaction->price }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
