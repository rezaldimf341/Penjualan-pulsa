<?php

namespace Database\Seeders; // ← WAJIB: namespace ini!

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceCategorySeeder extends Seeder // ← Nama class harus sama dengan filename
{
    public function run(): void
    {
        // Data kategori harga
        $categories = [
            ['name' => 'Telkomsel', 'slug' => 'telkomsel', 'icon' => '📱', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'XL/Axiata', 'slug' => 'xl', 'icon' => '📡', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Indosat Ooredoo', 'slug' => 'indosat', 'icon' => '📶', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tri', 'slug' => 'tri', 'icon' => '🔷', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Smartfren', 'slug' => 'smartfren', 'icon' => '🟣', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Token PLN', 'slug' => 'pln', 'icon' => '⚡', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'E-Money', 'slug' => 'emoney', 'icon' => '💳', 'created_at' => now(), 'updated_at' => now()],
        ];
        
        // Insert ke database (skip jika sudah ada)
        foreach ($categories as $cat) {
            DB::table('price_categories')->updateOrInsert(
                ['slug' => $cat['slug']], 
                $cat
            );
        }
        
        $this->command->info('✅ Price categories seeded successfully!');
    }
}