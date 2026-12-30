<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters: a seeder runs after the ones it depends on
        $this->call([
            UserSeeder::class,
            CitySeeder::class,
            AddressSeeder::class,
            SliderSeeder::class,
            ServiceSeeder::class,
            PropertySeeder::class,
            PropertyPriceSeeder::class,
            PromotionSeeder::class,
            AdSeeder::class,
        ]);
    }
}