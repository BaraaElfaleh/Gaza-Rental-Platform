<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class AdSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $properties = Property::where('status', 'available')->orderBy('id')->take(2)->get();

        foreach ($properties->values() as $i => $property) {
            $ad = $property->ads()->firstOrNew(['title' => 'إعلان: '.$property->title]);

            // forceFill because 'status' is not mass assignable
            $ad->forceFill([
                'description' => 'إعلان تجريبي.',
                'start_date' => today(),
                'end_date' => today()->addMonth(),
                'status' => $i === 0 ? 'approved' : 'pending',
            ])->save();
        }
    }
}
