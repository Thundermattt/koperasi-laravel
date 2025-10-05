<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sales;
use App\Models\Customer;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sales::with('customer')->orderByDesc('id_sales')->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('sales.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_sales' => 'required|date',
            'id_customer' => 'required|exists:customers,id_customer',
            'do_number' => 'nullable|string',
            'status' => 'required|string',
        ]);

        Sales::create($request->all());

        return redirect()->route('sales.index')->with('success', 'Data sales berhasil disimpan.');
    }

    public function edit($id)
    {
        $sales = Sales::findOrFail($id);
        $customers = Customer::all();
        return view('sales.edit', compact('sales', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tgl_sales' => 'required|date',
            'id_customer' => 'required|exists:customers,id_customer',
            'do_number' => 'nullable|string',
            'status' => 'required|string',
        ]);

        $sales = Sales::findOrFail($id);
        $sales->update($request->all());

        return redirect()->route('sales.index')->with('success', 'Data sales berhasil diupdate.');
    }

    public function destroy($id)
    {
        $sales = Sales::findOrFail($id);
        $sales->delete();

        return redirect()->route('sales.index')->with('success', 'Data sales berhasil dihapus.');
    }
}
