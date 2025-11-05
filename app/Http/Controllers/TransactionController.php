<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
class TransactionController extends Controller
{
    //
    public function index(){
        $transactions = Transaction::with('items.product', 'user')
            ->latest()
            ->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create(){
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }
}
