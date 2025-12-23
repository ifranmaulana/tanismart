<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionModel;
use App\Models\ProdukModel;
use Carbon\Carbon;

class HistoryController extends Controller
{
    public function detail($id)
    {
        $transaction = TransactionModel::find($id);
        $product = ProdukModel::find($transaction->product_id);
        return view('detail_pesanan',
        [
            'transaction' => $transaction,
            'product' => $product 
        ]);
    }

   public function update()
    {
        $updated = TransactionModel::where('status_pesanan', 'sedang diproses')
                    ->update(['status_pesanan' => 'siap diambil']);

        if ($updated > 0) {
            return redirect()->back()->with('success', 'Semua pesanan berhasil diubah menjadi siap diambil.');
        }

        return redirect()->back()->with('error', 'Tidak ada pesanan yang sedang diproses.');
    }

public function report(Request $request)
{
    $query = TransactionModel::with('product');

    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('created_at', [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay(),
        ]);
    }

    elseif ($request->filled('start_date') && !$request->filled('end_date')) {
        $query->whereDate('created_at', Carbon::parse($request->start_date));
    }

    if ($request->filled('month')) {
        $month = date('m', strtotime($request->month));
        $year  = date('Y', strtotime($request->month));
        $query->whereYear('created_at', $year)
              ->whereMonth('created_at', $month);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $transactions = $query->orderBy('created_at', 'desc')->get();

    $summary = [
        'total'   => $transactions->count(),
        'income'  => $transactions->where('status', 'success')->sum('price'),
        'pending' => $transactions->where('status', 'pending')->count(),
        'success' => $transactions->where('status', 'success')->count(),
    ];

    return view('report', compact('transactions', 'summary'));
}

}
