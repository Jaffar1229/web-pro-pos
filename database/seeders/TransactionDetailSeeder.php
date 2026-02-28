<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $transactions = DB::table('transactions')->pluck('id')->toArray();
        $productIds = DB::table('products')->pluck('id')->toArray();

        if (empty($transactions) || empty($productIds)) {
            return;
        }

        $details = [];
        foreach ($transactions as $tIdx => $tid) {
            $lines = rand(1,3);
            for ($i = 0; $i < $lines; $i++) {
                $prodId = $productIds[array_rand($productIds)];
                $product = DB::table('products')->where('id', $prodId)->first();
                $qty = rand(1,5);
                $discount = rand(0, ($product->price ?? 10000) * 0.1);
                $unitPrice = $product->price ?? 10000;
                $lineTotal = ($unitPrice * $qty) - $discount;

                $details[] = [
                    'transaction_id' => $tid,
                    'product_id' => $prodId,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'discount_per_item' => $discount,
                    'line_total' => $lineTotal,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('transaction_details')->insert($details);
    }
}
