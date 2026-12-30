<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'تنظيف' => ['صيانة ونظافة', 'تنظيف العقار قبل الاستلام'],
            'إنترنت' => ['اتصالات', 'خط إنترنت داخل العقار'],
            'طاقة شمسية' => ['كهرباء', 'كهرباء بديلة من ألواح شمسية'],
            'تعبئة مياه' => ['مياه', 'تعبئة خزانات المياه'],
            'نقل أثاث' => ['نقل', 'نقل أثاث المستأجر'],
        ];

        foreach ($services as $name => [$category, $description]) {
            Service::updateOrCreate(
                ['name' => $name],
                ['category' => $category, 'description' => $description, 'status' => true]
            );
        }
    }
}