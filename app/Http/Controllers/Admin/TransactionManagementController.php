<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionManagementController extends Controller
{
    public function index()
    {
        // Mengambil semua transaksi dari database, diurutkan dari yang terbaru
        $transactions = Transaction::with('user')->latest()->paginate(10);
        
        return view('admin.transactions.index', compact('transactions'));
    }
}