<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before running this seeder.
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD') ?: Str::random(12);

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => 'Admin',
            'password' => Hash::make($password),
            'is_admin' => true,
        ])->save();

        $this->command->info("Admin login: {$email} / {$password}");
    }
}
