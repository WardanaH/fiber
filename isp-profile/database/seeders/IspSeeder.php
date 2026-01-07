<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Package;

class IspSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Layanan Utama
        $internet = Service::create([
            'name' => 'Fiber Internet',
            'description' => 'Koneksi internet stabil dengan teknologi fiber optik.'
        ]);

        // 2. Buat Paket-Paket di bawah layanan tersebut
        Package::create([
            'service_id' => $internet->id,
            'package_name' => 'Starter Pack',
            'speed' => '30 Mbps',
            'price' => 250000,
        ]);

        Package::create([
            'service_id' => $internet->id,
            'package_name' => 'Joy Full',
            'speed' => '50 Mbps',
            'price' => 350000,
        ]);

        Package::create([
            'service_id' => $internet->id,
            'package_name' => 'Gamer Pro',
            'speed' => '100 Mbps',
            'price' => 600000,
        ]);
    }
}
