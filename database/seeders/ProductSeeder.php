<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $products = [
            ['name' => 'Smartphone X200', 'category' => 'Elektronik', 'price' => 4500000, 'cost' => 3000000, 'stock' => 25],
            ['name' => 'LED TV 42"', 'category' => 'Elektronik', 'price' => 5500000, 'cost' => 3800000, 'stock' => 10],
            ['name' => 'Jeans Denim Classic', 'category' => 'Fashion', 'price' => 250000, 'cost' => 120000, 'stock' => 80],
            ['name' => 'T-Shirt Cotton', 'category' => 'Fashion', 'price' => 90000, 'cost' => 35000, 'stock' => 150],
            ['name' => 'Kopi Bubuk 250g', 'category' => 'Makanan & Minuman', 'price' => 60000, 'cost' => 30000, 'stock' => 200],
            ['name' => 'Air Mineral 600ml', 'category' => 'Makanan & Minuman', 'price' => 8000, 'cost' => 3000, 'stock' => 500],
            ['name' => 'Sunscreen SPF50', 'category' => 'Perawatan Pribadi', 'price' => 120000, 'cost' => 60000, 'stock' => 120],
            ['name' => 'Sikat Gigi Elektrik', 'category' => 'Perawatan Pribadi', 'price' => 350000, 'cost' => 200000, 'stock' => 40],
            ['name' => 'Vacuum Cleaner 1200W', 'category' => 'Peralatan Rumah Tangga', 'price' => 900000, 'cost' => 600000, 'stock' => 15],
            ['name' => 'Set Panci 5pcs', 'category' => 'Peralatan Rumah Tangga', 'price' => 350000, 'cost' => 200000, 'stock' => 30],
            ['name' => 'Novel: Perjalanan Waktu', 'category' => 'Buku & Media', 'price' => 85000, 'cost' => 30000, 'stock' => 60],
        ];

        $rows = [];
        foreach ($products as $p) {
            $categoryId = DB::table('categories')->where('name', $p['category'])->value('id') ?? 1;
            $sku = strtoupper(substr(Str::slug($p['name']),0,3)) . '-' . rand(1000,9999);
            $rows[] = [
                'category_id' => $categoryId,
                'name' => $p['name'],
                'sku' => $sku,
                'slug' => Str::slug($p['name']) . '-' . rand(100,999),
                'description' => $p['name'] . ' - quality product',
                'price' => $p['price'],
                'cost' => $p['cost'],
                'stock' => $p['stock'],
                'reorder_level' => 5,
                'image' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('products')->insert($rows);
    }
}
