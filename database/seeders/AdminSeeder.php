<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Creates the first real admin from environment variables. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        // Do nothing if not configured, and never overwrite an existing account
        if (! $email || ! $password || User::where('email', $email)->exists()) {
            return;
        }

        (new User)->forceFill([
            'name' => 'Admin',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ])->save();
    }
}
