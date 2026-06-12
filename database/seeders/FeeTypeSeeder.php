<?php

namespace Database\Seeders;

use App\Models\FeeType;
use Illuminate\Database\Seeder;

class FeeTypeSeeder extends Seeder
{
    public function run(): void
    {
        FeeType::create([
            'name' => 'Iuran Makan',
            'period_type' => 'monthly',
            'amount' => 450000,
            'is_active' => true,
        ]);

        FeeType::create([
            'name' => 'Iuran Kepondokan',
            'period_type' => 'monthly',
            'amount' => 250000,
            'is_active' => true,
        ]);

        FeeType::create([
            'name' => 'Iuran Kesantrian',
            'period_type' => 'yearly',
            'amount' => 750000,
            'is_active' => true,
        ]);
    }
}
