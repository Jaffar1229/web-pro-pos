<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $categories = [
            'Elektronik',
            'Fashion',
            'Makanan & Minuman',
            'Perawatan Pribadi',
            'Peralatan Rumah Tangga',
            'Buku & Media',
        ];

        $rows = array_map(fn($name) => [
            'name' => $name,
            'slug' => Str::slug($name),
            'created_at' => $now,
            'updated_at' => $now,
        ], $categories);

        DB::table('categories')->insert($rows);
    }
}
