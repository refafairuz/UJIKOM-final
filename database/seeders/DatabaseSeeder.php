<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PelangganSeeder::class);
        $this->call(ProdukSeeder::class);
        $this->call(DetailPenjualanSeeder::class);
        $this->call(PenjualanSeeder::class);
        $this->call(UserSeeder::class);

    }
}
