<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // import ini di paling atas controller

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('item')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::all();
        return view('transactions.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_item' => 'required|exists:items,id_item',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $amount = $request->quantity * $request->price;

        Transaction::create([
            'id_item' => $request->id_item,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'amount' => $amount,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        $items = Item::all();
        return view('transactions.edit', compact('transaction', 'items'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_item' => 'required|exists:items,id_item',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $transaction = Transaction::findOrFail($id);
        $amount = $request->quantity * $request->price;

        $transaction->update([
            'id_item' => $request->id_item,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'amount' => $amount,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }

    public function report()
    {
        $transactions = Transaction::with('item')->orderBy('created_at', 'desc')->get();
        return view('transactions.report', compact('transactions'));
    }

    public function reportPdf()
    {
        $transactions = Transaction::with('item')->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('transactions.report_pdf', compact('transactions'))
                ->setPaper('a4', 'portrait');

        return $pdf->download('transactions_report.pdf');
    }

}
