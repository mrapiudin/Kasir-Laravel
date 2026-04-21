<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->appends(['search' => $request->search]);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'user', 'items.product'])->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }
}
