<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalOrders' => Order::count(),
            'pendingPayments' => Payment::where('status', 'pending')->count(),
            'completedOrders' => Order::where('status', 'selesai')->count(),
        ]);
    }
}
