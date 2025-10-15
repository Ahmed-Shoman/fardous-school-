<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing users first (use delete instead of truncate to avoid foreign key issues)
        User::query()->delete();
        
        $users = [
            // طالب دور تاني
            [
                'is_active' => true,
                'name' => 'أحمد محمود علي',
                'email' => 'ahmed@example.com',
                'password' => Hash::make('password'),
                'code' => 'U001',
                'national_id' => '30303011215715',
                'religion' => 'مسلم',
                'status' => 'repeating',
                'gender' => 'ذكر',
                'stage_id' => 1,
                'grade_id' => 1,
                'classroom_id' => 1,
                'birth_date' => '2015-01-15',
                'phone' => '01012345671',
            ],

            // طالب مقيد
            [
                'is_active' => true,
                'name' => 'محمد حسن إبراهيم',
                'email' => 'mohamed@example.com',
                'password' => Hash::make('password'),
                'code' => 'U002',
                'national_id' => '30404011215716',
                'religion' => 'مسلم',
                'status' => 'enrolled',
                'gender' => 'ذكر',
                'stage_id' => 1,
                'grade_id' => 2,
                'classroom_id' => 2,
                'birth_date' => '2014-03-20',
                'phone' => '01012345672',
            ],

            // طالبة مستجدة
            [
                'is_active' => true,
                'name' => 'فاطمة أحمد محمد',
                'email' => 'fatma@example.com',
                'password' => Hash::make('password'),
                'code' => 'U003',
                'national_id' => '30505011215717',
                'religion' => 'مسلم',
                'status' => 'new',
                'gender' => 'أنثى',
                'stage_id' => 1,
                'grade_id' => 1,
                'classroom_id' => 1,
                'birth_date' => '2015-05-10',
                'phone' => '01012345673',
            ],

            // طالب منقول
            [
                'is_active' => true,
                'name' => 'عمر خالد سعيد',
                'email' => 'omar@example.com',
                'password' => Hash::make('password'),
                'code' => 'U004',
                'national_id' => '30606011215718',
                'religion' => 'مسلم',
                'status' => 'transferred',
                'gender' => 'ذكر',
                'stage_id' => 2,
                'grade_id' => 4,
                'classroom_id' => 3,
                'birth_date' => '2012-07-25',
                'phone' => '01012345674',
            ],

            // طالبة دور تاني
            [
                'is_active' => true,
                'name' => 'مريم يوسف عبدالله',
                'email' => 'mariam@example.com',
                'password' => Hash::make('password'),
                'code' => 'U005',
                'national_id' => '30707011215719',
                'religion' => 'مسيحي',
                'status' => 'repeating',
                'gender' => 'أنثى',
                'stage_id' => 2,
                'grade_id' => 5,
                'classroom_id' => 4,
                'birth_date' => '2011-09-12',
                'phone' => '01012345675',
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
