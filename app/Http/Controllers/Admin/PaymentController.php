<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Daftar semua pesanan
    public function index()
    {
        $orders = Order::with('user', 'payment')->latest()->get();

        return view('admin.payments.index', compact('orders'));
    }

    // Detail pesanan dan pembayarannya
    public function show(Order $order)
    {
        $order->load('user', 'items', 'payment');

        return view('admin.payments.show', compact('order'));
    }

    // Menampilkan gambar bukti pembayaran
    public function proof(Payment $payment)
    {
        abort_unless(Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path);
    }

    public function approve(Order $order)
    {
        abort_unless($order->payment?->status === 'pending', 403);

        $order->payment->update(['status' => 'disetujui', 'verified_at' => now()]);
        $order->update(['status' => 'diproses']);

        return back()->with('success', 'Pembayaran disetujui.');
    }

    public function reject(Request $request, Order $order)
    {
        abort_unless($order->payment?->status === 'pending', 403);

        $data = $request->validate(['rejection_reason' => 'required|string|max:500']);

        $order->payment->update([
            'status' => 'ditolak',
            'rejection_reason' => $data['rejection_reason'],
            'verified_at' => now(),
        ]);
        $order->update(['status' => 'menunggu_pembayaran']);

        return back()->with('success', 'Pembayaran ditolak.');
    }

    // Mengubah status setelah pembayaran disetujui
    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($order->payment?->status === 'disetujui', 403);

        $data = $request->validate(['status' => 'required|in:diproses,dikirim,selesai']);

        $order->update($data);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
