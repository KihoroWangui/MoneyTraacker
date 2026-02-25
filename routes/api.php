<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;

// ---------- User Routes ----------
Route::post('/users', [UserController::class, 'store'])->name('users.store');           // Create new user
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');       // Get user profile with wallets & total balance

// ---------- Wallet Routes ----------
Route::post('/wallets', [WalletController::class, 'store'])->name('wallets.store');      // Create wallet
Route::get('/wallets/{wallet}', [WalletController::class, 'show'])->name('wallets.show'); // Get wallet details

// ---------- Transaction Routes ----------
// Use the WalletController's addTransaction method
Route::post('/wallets/{wallet}/transactions', [WalletController::class, 'addTransaction'])->name('transactions.store'); // Add income/expense

// ---------- Optional: Health Check ----------
Route::get('/ping', function () {
    return response()->json(['status' => 'ok'], 200);
});

// ---------- Fallback for undefined API endpoints ----------
Route::fallback(function () {
    return response()->json(['message' => 'API endpoint not found'], 404);
});
