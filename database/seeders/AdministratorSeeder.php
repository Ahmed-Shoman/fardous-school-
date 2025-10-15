<?php

namespace Database\Seeders;

use App\Models\Administrator;
use Illuminate\Database\Seeder;

class AdministratorSeeder extends Seeder
{
    public function run(): void
    {
        Administrator::create([
            'governorate' => 'المنصورة',
            'directorate' => 'إدارة غرب المنصورة التعليمية',
            'administration' => 'مديرية التربية والتعليم بالدقهلية',
            'school' => 'مدرسة الفردوس الرسمية المتميزة للغات',
            'principal' => 'أ/ محمد أحمد السيد',
            'student_affairs_vice' => 'أ/ فاطمة محمود علي',
            'it_officer' => 'أ/ أحمد محمد حسن',
            'academic_year' => '2025/2026',
            'age_on' => now()->toDateString(),
            'behavior_form_on' => now()->toDateString(),
            'student_affairs_officer' => 'أ/ سارة عبدالله',
        ]);
    }
}
