<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;

class TransactionController extends Controller
{
    //
    public function index(){
        $transactions = Transaction::with('items.product', 'user')
            ->latest()
            ->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function create(){
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request){

        $total = (int)$request->total;
        $paid = (int)$request->paid;
        $change = 0;
        if($request->change != '-' ){
            $change = (int)$request->change;
        }

        DB::transaction(function () use ($request) {
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total'   => $request->total,
                'paid'    => $request->paid,
                'change'  => $request->change,
5            ]);

            foreach (json_decode($request->items, true) as $item) {
                $product = Product::find($item['product_id']);

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'quantity'       => $item['qty'],
                    'price'          => $product->price,
                    'subtotal'       => $product->price * $item['qty'],
                ]);

                $product->decrement('stock', $item['qty']);
            }
        });

        return redirect()->route('transactions.index')
                        ->with('success', 'Transaksi berhasil disimpan!');
    }

}
