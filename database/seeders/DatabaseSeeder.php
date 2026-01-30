<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Plans
        $this->call([
            PlanSeeder::class,
        ]);

        // Create Demo User
        $user = User::create([
            'name' => 'Demo User',
            'username' => 'demo',
            'email' => 'demo@siapwarmindo.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'warmindo_name' => 'Warmindo Demo',
            'warmindo_location' => 'Jakarta',
            'bio' => 'Demo account for SIAP Warmindo',
        ]);

        // Create trial subscription for demo user
        $freePlan = Plan::where('slug', 'free')->first();
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $freePlan->id,
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(3),
            'started_at' => now(),
            'ends_at' => now()->addDays(3),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Mie Rebus', 'order' => 1],
            ['name' => 'Mie Goreng', 'order' => 2],
            ['name' => 'Minuman', 'order' => 3],
            ['name' => 'Tambahan', 'order' => 4],
        ];

        foreach ($categories as $index => $categoryData) {
            $category = Category::create([
                'user_id' => $user->id,
                'name' => $categoryData['name'],
                'order' => $categoryData['order'],
            ]);

            // Create menus for each category
            if ($category->name === 'Mie Rebus') {
                $menus = [
                    ['name' => 'Mie Rebus Biasa', 'price' => 10000],
                    ['name' => 'Mie Rebus + Telur', 'price' => 13000],
                    ['name' => 'Mie Rebus Spesial', 'price' => 15000],
                    ['name' => 'Mie Rebus Jumbo', 'price' => 18000],
                ];
            } elseif ($category->name === 'Mie Goreng') {
                $menus = [
                    ['name' => 'Mie Goreng Biasa', 'price' => 10000],
                    ['name' => 'Mie Goreng + Telur', 'price' => 13000],
                    ['name' => 'Mie Goreng Spesial', 'price' => 15000],
                    ['name' => 'Mie Goreng Jumbo', 'price' => 18000],
                ];
            } elseif ($category->name === 'Minuman') {
                $menus = [
                    ['name' => 'Es Teh Manis', 'price' => 3000],
                    ['name' => 'Teh Hangat', 'price' => 3000],
                    ['name' => 'Jeruk Dingin', 'price' => 5000],
                    ['name' => 'Jeruk Panas', 'price' => 5000],
                    ['name' => 'Kopi Hitam', 'price' => 4000],
                ];
            } else { // Tambahan
                $menus = [
                    ['name' => 'Telur', 'price' => 3000],
                    ['name' => 'Bakso', 'price' => 2000],
                    ['name' => 'Sosis', 'price' => 3000],
                    ['name' => 'Kerupuk', 'price' => 1000],
                ];
            }

            foreach ($menus as $menuData) {
                Menu::create([
                    'user_id' => $user->id,
                    'category_id' => $category->id,
                    'name' => $menuData['name'],
                    'price' => $menuData['price'],
                    'is_available' => true,
                ]);
            }
        }

        $this->command->info('✅ Demo data created successfully!');
        $this->command->info('📧 Email: demo@siapwarmindo.com');
        $this->command->info('🔑 Password: password');
    }
}
