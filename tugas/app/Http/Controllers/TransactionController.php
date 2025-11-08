<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        Transaction::create($request->all());
        return redirect('/transactions');
    }

    public function edit($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return redirect('/transactions')->with('error', 'Transaction not found!');
        }
        return view('edit2', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return redirect('/transactions')->with('error', 'Transaction not found!');
        }
        $transaction->update($request->all());
        return redirect('/transactions');
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return redirect('/transactions')->with('error', 'Transaction not found!');
        }
        $transaction->delete();
        return redirect('/transactions')->with('success', 'Transaction deleted successfully!');
    }
}