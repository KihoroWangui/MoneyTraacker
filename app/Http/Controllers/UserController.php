<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Store a new user.
     * POST /api/users
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ], 201); // ✅ ensures 201 Created
    }

    /**
     * Show user with wallets and total balance.
     * GET /api/users/{user}
     */
    public function show($id)
    {
        $user = User::with('wallets.transactions')->findOrFail($id);
        $totalBalance = $user->wallets->sum('balance');

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'wallets' => $user->wallets->map(function ($wallet) {
                    return [
                        'id' => $wallet->id,
                        'name' => $wallet->name,
                        'balance' => $wallet->balance,
                        'transactions' => $wallet->transactions
                    ];
                }),
            ],
            'total_balance' => $totalBalance,
        ]);
    }
}
