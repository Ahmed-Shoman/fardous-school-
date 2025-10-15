<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FilamentAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Filament Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'national_id' => '12345678901234',
            'code' => 'ADMIN001',
            'is_active' => 1,
        ]);

        echo "✅ Filament Admin user created successfully!\n";
        echo "Email: admin@admin.com\n";
        echo "Password: 12345678\n";
    }
}
