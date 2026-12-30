<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertyPriceSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        foreach (Property::all() as $property) {
            $daily = max(10, (int) round($property->area_sqm / 5));
            $prices = ['daily' => $daily, 'monthly' => $daily * 20, 'yearly' => $daily * 200];

            foreach ($prices as $period => $price) {
                $property->prices()->updateOrCreate(
                    ['rental_period' => $period, 'season_type' => 'regular'],
                    ['price' => $price],
                );
            }
        }
    }
}
