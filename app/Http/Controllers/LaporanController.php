<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use PDF;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Filter tanggal
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->toDateString();

        $transactions = Transaction::whereBetween('tanggal', [$startDate, $endDate])
            ->with(['customer', 'sales'])
            ->get();

        return view('laporan.index', compact('transactions', 'startDate', 'endDate'));
    }

    public function cetak(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $transactions = Transaction::whereBetween('tanggal', [$startDate, $endDate])
            ->with(['customer', 'sales'])
            ->get();

        $pdf = PDF::loadView('laporan.cetak', compact('transactions', 'startDate', 'endDate'));
        return $pdf->download("Laporan_Transaksi_{$startDate}_sd_{$endDate}.pdf");
    }
}
