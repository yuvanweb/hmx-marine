<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'admin@hmxmarine.com');

        if (User::where('email', $email)->exists()) {
            return; // never reset an existing admin password on re-seed
        }

        $password = (string) env('ADMIN_PASSWORD', '');
        $generated = $password === '';
        if ($generated) {
            $password = Str::password(20);
        }

        User::create([
            'name' => 'HMX Administrator',
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ])->forceFill(['email_verified_at' => now()])->save();

        if ($generated) {
            $this->command?->warn("Admin created: {$email} / {$password}  — change it after first login.");
        }
    }
}
