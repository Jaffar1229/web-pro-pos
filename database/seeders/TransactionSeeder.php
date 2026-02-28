<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $userId = DB::table('users')->where('role', 'cashier')->value('id') ?? DB::table('users')->value('id');

        $customers = DB::table('customers')->pluck('id')->toArray();
        $product = DB::table('products')->first();

        $transactions = [
            [
                'transaction_number' => 'TRX-' . now()->format('YmdHis') . '-1',
                'user_id' => $userId,
                'customer_id' => $customers[0] ?? null,
                'payment_method' => 'cash',
                'subtotal' => 500000,
                'tax' => 50000,
                'discount' => 20000,
                'total' => 530000,
                'amount_paid' => 530000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembayaran tunai',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'transaction_number' => 'TRX-' . now()->format('YmdHis') . '-2',
                'user_id' => $userId,
                'customer_id' => $customers[1] ?? null,
                'payment_method' => 'transfer',
                'subtotal' => 1200000,
                'tax' => 0,
                'discount' => 50000,
                'total' => 1150000,
                'amount_paid' => 1150000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Transfer bank BCA',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'transaction_number' => 'TRX-' . now()->format('YmdHis') . '-3',
                'user_id' => $userId,
                'customer_id' => $customers[2] ?? null,
                'payment_method' => 'credit_card',
                'subtotal' => 750000,
                'tax' => 0,
                'discount' => 25000,
                'total' => 725000,
                'amount_paid' => 725000,
                'change' => 0,
                'status' => 'completed',
                'notes' => 'Pembayaran via kartu kredit',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'transaction_number' => 'TRX-' . now()->format('YmdHis') . '-4',
                'user_id' => $userId,
                'customer_id' => $customers[3] ?? null,
                'payment_method' => 'cash',
                'subtotal' => 200000,
                'tax' => 0,
                'discount' => 10000,
                'total' => 190000,
                'amount_paid' => 200000,
                'change' => 10000,
                'status' => 'completed',
                'notes' => 'Quick sale',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('transactions')->insert($transactions);
    }
}
