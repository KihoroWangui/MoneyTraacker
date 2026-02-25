<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
        ]);

        $wallet = Wallet::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'balance' => 0,
        ]);

        return response()->json($wallet, 201);
    }

    
    public function show($id)
    {
        $wallet = Wallet::with('transactions')->findOrFail($id);
        return response()->json($wallet);
    }

    
    public function addTransaction(Request $request, $walletId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:credit,debit',
        ]);

        $wallet = Wallet::findOrFail($walletId);

        $transaction = Transaction::create([
            'wallet_id' => $wallet->id,
            'amount' => $request->amount,
            'type' => $request->type,
        ]);

        
        if ($request->type === 'credit') {
            $wallet->balance += $request->amount;
        } else {
            $wallet->balance -= $request->amount;
        }
        $wallet->save();

        return response()->json($transaction, 201);
    }
}
