<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu masih kosong.');
        }

        $total = $cart->items->sum(function ($item) {
            $price = $item->product ? $item->product->price : 0;
            return $price * $item->quantity;
        });

        return view('checkout.index', compact('cart', 'total'));
    }

    // Memproses checkout dan membuat data pesanan ke database
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu masih kosong.');
        }

        $total = $cart->items->sum(function ($item) {
            $price = $item->product ? $item->product->price : 0;
            return $price * $item->quantity;
        });

        DB::transaction(function () use ($request, $cart, $total) {
            // Membuat pesanan (menyesuaikan tabel orders dari Anggota 4)
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'notes' => $request->notes,
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                $price = $item->product ? $item->product->price : 0;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $price,
                    'subtotal' => $price * $item->quantity,
                ]);
            }

            // Kosongkan keranjang setelah checkout
            $cart->items()->delete();
        });

        return redirect()->route('cart.index')->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.');
    }
}
