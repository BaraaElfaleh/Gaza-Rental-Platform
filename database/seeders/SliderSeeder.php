<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            'اعثر على بيتك القادم' => 'عقارات متنوعة في مدن قطاع غزة.',
            'اعرض عقارك' => 'أضف عقارك ووصل للمستأجرين بسهولة.',
        ];

        foreach ($sliders as $title => $description) {
            // Images are added later, once S3 uploads are ready
            Slider::updateOrCreate(['title' => $title], ['description' => $description]);
        }
    }
}
