<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // Riwayat pesanan milik pelanggan yang login
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Detail satu pesanan
    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);

        $order->load('items', 'payment');

        return view('orders.show', compact('order'));
    }

    // Form upload bukti pembayaran
    public function payment(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);
        abort_unless($order->status === 'menunggu_pembayaran', 403);

        return view('checkout.payment', compact('order'));
    }

    // Menyimpan bukti pembayaran
    public function uploadProof(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);
        abort_unless($order->status === 'menunggu_pembayaran', 403);

        $request->validate([
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Hapus bukti lama kalau upload ulang setelah ditolak
        if ($order->payment) {
            Storage::disk('local')->delete($order->payment->proof_path);
        }

        // Disimpan di folder privat, tidak bisa dibuka lewat URL langsung
        $path = $request->file('proof')->store('payment-proofs', 'local');

        $order->payment()->updateOrCreate([], [
            'proof_path' => $path,
            'status' => 'pending',
            'rejection_reason' => null,
            'verified_at' => null,
        ]);

        $order->update(['status' => 'menunggu_verifikasi']);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}
