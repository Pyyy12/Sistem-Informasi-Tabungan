<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today()->format('Y-m-d');

        // Mengambil data transaksi khusus hari ini milik user yang sedang login
        $transactionsToday = $user->transactions()
            ->whereDate('transaction_date', $today)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPemasukanToday = $transactionsToday->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaranToday = $transactionsToday->where('type', 'pengeluaran')->sum('amount');
        $saldoToday = $totalPemasukanToday - $totalPengeluaranToday;

        return view('dashboard', compact('transactionsToday', 'totalPemasukanToday', 'totalPengeluaranToday', 'saldoToday'));
    }

    public function index()
    {
        // Mengambil seluruh riwayat transaksi milik user
        $transactions = Auth::user()->transactions()->orderBy('transaction_date', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:pemasukan,pengeluaran',
            'transaction_date' => 'required|date',
        ]);

        Auth::user()->transactions()->create([
            'description' => $request->description,
            'amount' => $request->amount,
            'type' => $request->type,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Catatan transaksi baru berhasil ditambahkan.');
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:pemasukan,pengeluaran',
            'transaction_date' => 'required|date',
        ]);

        $transaction->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'type' => $request->type,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Data transaksi berhasil dihapus.');
    }
}