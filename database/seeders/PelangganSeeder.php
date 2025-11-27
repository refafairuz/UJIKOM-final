<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([
            "nama" => "jaki",
        ]);

        Pelanggan::create([
            "nama" => "arya",
        ]);

        Pelanggan::create([
            "nama" => "amay",
        ]);

        Pelanggan::create([
            "nama" => "reja",
        ]);

        Pelanggan::create([
            "nama" => "talon",
        ]);
    }
}
