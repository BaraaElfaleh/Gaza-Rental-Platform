<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\CitySeeder;
use Database\Seeders\AddressSeeder;
use Database\Seeders\SliderSeeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\PropertyPriceSeeder;
use Database\Seeders\PromotionSeeder;
use Database\Seeders\AdSeeder;
use Database\Seeders\BookingSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\ReviewSeeder;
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
            PropertyServiceSeeder::class,
            PropertyPriceSeeder::class,
            PromotionSeeder::class,
            AdSeeder::class,
            BookingSeeder::class,
            PaymentSeeder::class,
            ReviewSeeder::class,
        
        ]);
    }
}