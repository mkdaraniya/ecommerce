<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['name' => 'US Dollar', 'code' => 'USD', 'symbol' => '$', 'exchange_rate' => 1.000000, 'decimal_places' => 2, 'is_base' => true, 'is_active' => true, 'display_order' => 1],
            ['name' => 'Euro', 'code' => 'EUR', 'symbol' => '€', 'exchange_rate' => 0.920000, 'decimal_places' => 2, 'is_base' => false, 'is_active' => true, 'display_order' => 2],
            ['name' => 'British Pound', 'code' => 'GBP', 'symbol' => '£', 'exchange_rate' => 0.790000, 'decimal_places' => 2, 'is_base' => false, 'is_active' => true, 'display_order' => 3],
            ['name' => 'Indian Rupee', 'code' => 'INR', 'symbol' => '₹', 'exchange_rate' => 83.500000, 'decimal_places' => 2, 'is_base' => false, 'is_active' => true, 'display_order' => 4],
            ['name' => 'Japanese Yen', 'code' => 'JPY', 'symbol' => '¥', 'exchange_rate' => 149.500000, 'decimal_places' => 0, 'is_base' => false, 'is_active' => true, 'display_order' => 5],
            ['name' => 'Australian Dollar', 'code' => 'AUD', 'symbol' => 'A$', 'exchange_rate' => 1.540000, 'decimal_places' => 2, 'is_base' => false, 'is_active' => true, 'display_order' => 6],
        ];

        foreach ($currencies as $currency) {
            Currency::firstOrCreate(['code' => $currency['code']], $currency);
        }
    }
}
