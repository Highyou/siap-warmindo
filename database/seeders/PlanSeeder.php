<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free Plan',
                'slug' => 'free',
                'price' => 0,
                'features' => [
                    'Trial 3 hari',
                    'Unlimited pesanan per hari',
                    'Cetak label otomatis',
                    'Dashboard basic',
                    'Laporan harian',
                    'Support WhatsApp',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro Plan',
                'slug' => 'pro',
                'price' => 199000,
                'features' => [
                    'Unlimited pesanan per hari',
                    'Cetak label otomatis',
                    'Dashboard real time',
                    'Laporan harian & bulanan',
                    'Manajemen stok bahan baku',
                    'Multi user (kasir & dapur)',
                    'Support WhatsApp 24/7',
                    'Update fitur gratis selamanya',
                    'Backup data otomatis',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
