<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts have a known password: never create them in production
        if (app()->isProduction()) {
            return;
        }

        $users = [
            ['name' => 'مدير النظام', 'email' => 'admin@aqar.test', 'phone' => '0590000001', 'role' => 'admin'],
            ['name' => 'مؤجر تجريبي', 'email' => 'landlord@aqar.test', 'phone' => '0590000002', 'role' => 'landlord'],
            ['name' => 'مستأجر تجريبي', 'email' => 'tenant@aqar.test', 'phone' => '0590000003', 'role' => 'tenant'],
        ];

        foreach ($users as $data) {
            // forceFill because 'role' is not mass assignable
            User::firstOrNew(['email' => $data['email']])
                ->forceFill($data + ['password' => 'password'])
                ->save();
        }
    }
}
