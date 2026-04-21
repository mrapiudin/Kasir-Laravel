<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\Customer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('customer');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(10)->appends(['search' => $request->search]);
        return view('staff.pembelian.index', compact('transactions'));
    }

    public function create()
    {
        // Get available products
        $products = Product::where('stock', '>', 0)->get();
        return view('staff.pembelian.create', compact('products'));
    }

    // Step 1: Receiving Cart from POS View
    public function processCart(Request $request)
    {
        $cart = json_decode($request->cart_data, true);
        if (!$cart || count($cart) === 0) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        session()->put('pos_cart', $cart);
        return redirect()->route('staff.pembelian.checkout');
    }

    // Step 2: Checkout / Payment & Member Selection
    public function checkout()
    {
        $cart = session()->get('pos_cart');
        if (!$cart) {
            return redirect()->route('staff.pembelian.create');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        return view('staff.pembelian.checkout', compact('cart', 'subtotal'));
    }

    // AJAX Endpoint for Customer Lookup
    public function checkCustomer(Request $request)
    {
        $customer = Customer::where('phone', $request->phone)->first();
        if ($customer) {
            return response()->json([
                'success' => true,
                'customer' => $customer
            ]);
        }
        return response()->json(['success' => false]);
    }

    // Step 3: Finalize Transaction
    public function store(Request $request)
    {
        $cart = session()->get('pos_cart');
        if (!$cart) {
            return redirect()->route('staff.pembelian.create')->with('error', 'Keranjang sudah expired atau kosong.');
        }

        $request->validate([
            'payment_amount' => 'required|numeric',
            'phone' => 'nullable|string', // If member
            'use_points' => 'nullable|boolean',
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
            // Check stock again
            $product = Product::find($item['id']);
            if (!$product || $product->stock < $item['qty']) {
                return redirect()->route('staff.pembelian.create')
                    ->with('error', 'Stok tidak cukup untuk produk ' . ($product ? $product->name : $item['id']));
            }
        }

        $customer = null;
        $discountPoints = 0;
        $discountAmount = 0;

        if ($request->phone) {
            $customer = Customer::where('phone', $request->phone)->first();
            if ($customer && $request->use_points) {
                // Determine how many points to use. 1 point = Rp 100.
                // Assuming use all points initially.
                $discountPoints = $customer->points;
                $potentialDiscount = $discountPoints * 100;

                if ($potentialDiscount >= $subtotal) {
                    $discountAmount = $subtotal;
                    $discountPoints = ceil($subtotal / 100);
                } else {
                    $discountAmount = $potentialDiscount;
                }
            }
        }

        $grandTotal = $subtotal - $discountAmount;

        if ($request->payment_amount < $grandTotal) {
            return redirect()->back()->with('error', 'Uang pembayaran kurang!');
        }

        $invoice_no = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        
        $pointsEarned = 0;
        if ($customer) {
            // Earn points: let's say 1 point for every Rp 10,000 of final grand total
            $pointsEarned = floor($grandTotal / 10000);
        }

        $transaction = Transaction::create([
            'invoice_no' => $invoice_no,
            'user_id' => Auth::id(),
            'customer_id' => $customer ? $customer->id : null,
            'subtotal' => $subtotal,
            'tax' => 0,
            'discount_points' => $discountPoints,
            'discount_amount' => $discountAmount,
            'grand_total' => $grandTotal,
            'payment_amount' => $request->payment_amount,
            'points_earned' => $pointsEarned,
            'status' => 'completed',
        ]);

        foreach ($cart as $item) {
            $product = Product::find($item['id']);
            
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'qty' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['qty'],
            ]);

            // Deduct stock
            $product->decrement('stock', $item['qty']);
        }

        // Update Customer Points
        if ($customer) {
            $customer->decrement('points', $discountPoints);
            $customer->increment('points', $pointsEarned);
        }

        session()->forget('pos_cart');

        return redirect()->route('staff.pembelian.show', $transaction->id)->with('success', 'Transaksi Berhasil!');
    }

    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'items.product', 'user'])->findOrFail($id);
        return view('staff.pembelian.show', compact('transaction'));
    }

    public function receiptPdf($id)
    {
        $transaction = Transaction::with(['customer', 'items.product', 'user'])->findOrFail($id);
        $pdf = Pdf::loadView('staff.pembelian.pdf', compact('transaction'));
        return $pdf->download($transaction->invoice_no . '.pdf');
    }
}
