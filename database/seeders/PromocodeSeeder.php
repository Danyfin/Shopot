<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promocode;
use Carbon\Carbon;

class PromocodeSeeder extends Seeder
{
    public function run(): void
    {
        Promocode::create([
            'code' => 'WELCOME10',
            'discount_percent' => 10,
            'max_uses' => 100,
            'valid_from' => Carbon::now(),
            'valid_to' => Carbon::now()->addMonth(),
            'is_active' => true,
        ]);

        Promocode::create([
            'code' => 'SUMMER20',
            'discount_percent' => 20,
            'max_uses' => 50,
            'valid_from' => Carbon::now(),
            'valid_to' => Carbon::now()->addDays(15),
            'is_active' => true,
        ]);

        Promocode::create([
            'code' => 'FIXED500',
            'discount_amount' => 500,
            'max_uses' => 200,
            'valid_from' => Carbon::now(),
            'valid_to' => Carbon::now()->addYear(),
            'is_active' => true,
        ]);

        Promocode::create([
            'code' => 'BIGSALE30',
            'discount_percent' => 30,
            'max_uses' => 30,
            'valid_from' => Carbon::now(),
            'valid_to' => Carbon::now()->addDays(7),
            'is_active' => true,
        ]);
    }
}