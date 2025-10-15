<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // حذف الأدمن القديم
        Admin::query()->delete();
        
        $admins = [
            [
                'name' => 'أحمد محمد',
                'email' => 'admin@alferdous.com',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ],
            [
                'name' => 'فاطمة علي',
                'email' => 'fatema@alferdous.com',
                'password' => Hash::make('password'),
                'role' => 'stage_admin',
                'stage_id' => 1, // المرحلة الابتدائية
                'is_active' => true,
            ],
            [
                'name' => 'محمود حسن',
                'email' => 'mahmoud@alferdous.com',
                'password' => Hash::make('password'),
                'role' => 'stage_admin',
                'stage_id' => 2, // المرحلة الإعدادية
                'is_active' => true,
            ],
        ];

        foreach ($admins as $admin) {
            Admin::create($admin);
        }
    }
}
