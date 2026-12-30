<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $properties = Property::where('status', 'available')->orderBy('id')->take(2)->get();

        foreach ($properties as $property) {
            $property->promotions()->updateOrCreate(
                ['title' => 'خصم تجريبي'],
                [
                    'discount_percentage' => 10,
                    'start_date' => today(),
                    'end_date' => today()->addMonths(3),
                ],
            );
        }
    }
}
