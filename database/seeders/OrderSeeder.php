<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'pelanggan@bakery.com'],
            [
                'name' => 'Pelanggan Contoh',
                'password' => Hash::make('pelanggan123'),
                'role' => 'customer',
            ]
        );

        $order = Order::firstOrCreate(
            ['order_code' => 'ORD-001'],
            [
                'user_id' => $user->id,
                'total' => 45000,
                'address' => 'Jl. Contoh No. 1, Surabaya',
            ]
        );

        if ($order->items()->doesntExist()) {
            $order->items()->createMany([
                ['product_name' => 'Roti Cokelat', 'price' => 10000, 'quantity' => 3],
                ['product_name' => 'Roti Keju', 'price' => 15000, 'quantity' => 1],
            ]);
        }
    }
}
