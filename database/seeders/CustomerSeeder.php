<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $customers = [
            ['name' => 'Budi Santoso', 'email' => 'budi.s@example.com', 'phone' => '081234567890', 'address' => 'Jl. Merdeka 10, Jakarta', 'type' => 'retail', 'company' => null],
            ['name' => 'Toko Makmur', 'email' => 'tokomakmur@example.com', 'phone' => '02155667788', 'address' => 'Jl. Raya No.5, Bandung', 'type' => 'wholesale', 'company' => 'Toko Makmur'],
            ['name' => 'Siti Aminah', 'email' => 'siti.aminah@example.com', 'phone' => '081298765432', 'address' => 'Jl. Melati 7, Surabaya', 'type' => 'retail', 'company' => null],
            ['name' => 'CV. Sumber Jaya', 'email' => 'sumberjaya@example.com', 'phone' => '03188776655', 'address' => 'Jl. Industri 2, Sidoarjo', 'type' => 'wholesale', 'company' => 'CV. Sumber Jaya'],
            ['name' => 'Anton Wijaya', 'email' => 'anton.w@example.com', 'phone' => '082112345678', 'address' => 'Jl. Buah Batu 12, Bandung', 'type' => 'retail', 'company' => null],
            ['name' => 'PT. Grosir Sejahtera', 'email' => 'grosir@example.com', 'phone' => '02133445566', 'address' => 'Kawasan Distribusi No.3, Jakarta', 'type' => 'wholesale', 'company' => 'PT. Grosir Sejahtera'],
        ];

        $rows = array_map(fn($c) => array_merge($c, ['created_at' => $now, 'updated_at' => $now]), $customers);

        DB::table('customers')->insert($rows);
    }
}
