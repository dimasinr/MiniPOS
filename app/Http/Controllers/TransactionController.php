<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function adminIndex()
    {
        $transactions = Transaction::with('user')
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);
        return view('admin.transactions.index', compact('transactions'));
    }

    public function adminShow(Transaction $transaction)
    {
        $transaction->load('user', 'items.product');
        return view('admin.transactions.show', compact('transaction'));
    }

    public function customerIndex()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);
        return view('customer.transactions.index', compact('transactions'));
    }

    public function customerShow(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
        $transaction->load('items.product');
        return view('customer.transactions.show', compact('transaction'));
    }

    public function create()
    {
        $products = Product::orderBy('name', 'asc')->get();
        return view('customer.transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $products = $request->input('products', []);
        $items = [];
        $totalQuantity = 0;
        $totalPrice = 0;

        foreach ($products as $productId => $quantity) {
            if ($quantity > 0) {
                $product = Product::find($productId);
                if ($product) {
                    $subtotal = $product->price * $quantity;
                    $items[] = [
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'subtotal' => $subtotal
                    ];
                    $totalQuantity += $quantity;
                    $totalPrice += $subtotal;
                }
            }
        }

        if (empty($items)) {
            return back()->withErrors(['error' => 'Pilih minimal satu produk']);
        }

        DB::transaction(function () use ($items, $totalQuantity, $totalPrice) {
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_quantity' => $totalQuantity,
                'total_price' => $totalPrice,
                'transaction_date' => now(),
            ]);

            foreach ($items as $item) {
                $transaction->items()->create($item);
            }
        });

        return redirect()->route('customer.transactions.index');
    }
}
