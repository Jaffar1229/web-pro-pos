<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->get('q');
        $transactions = Transaction::with(['customer', 'user'])
            ->when($q, fn($query) => 
                $query->where('transaction_number', 'like', "%{$q}%")
                      ->orWhereHas('customer', fn($q) => $q->where('name', 'like', "%{$q}%"))
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('transactions.index', compact('transactions', 'q'));
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['customer', 'user', 'details.product']);
        return view('transactions.show', compact('transaction'));
    }
}
