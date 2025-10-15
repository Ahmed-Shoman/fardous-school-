<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialization;

class SpecializationSeeder extends Seeder
{
    public function run(): void
    {
        // حذف التخصصات القديمة
        Specialization::query()->delete();
        
        $specializations = [
            
            'لغة عربية',
            'لغة إنجليزية',
            'لغة فرنسية',
            'رياضيات',
            'علوم (فيزياء)',
            'علوم (كيمياء)',
            'علوم (أحياء)',
            'علوم (جيولوجيا)',
            'تاريخ',
            'جغرافيا',
            'فلسفة واجتماع',
            'علم نفس',
            'تربية رياضية',
            'تربية فنية',
            'تربية موسيقية',
            'اقتصاد منزلي',
            'حاسب آلي',
            'طب',
            'طب أسنان',
            'صيدلة',
            'طب بيطري',
            'هندسة مدني',
            'هندسة كهرباء',
            'هندسة ميكانيكا',
            'هندسة معمارية',
            'هندسة حاسبات',
            'حاسبات ومعلومات',
            'علوم حاسب',
            'نظم معلومات',
            'تجارة',
            'محاسبة',
            'إدارة أعمال',
            'حقوق',
            'آداب',
            'إعلام',
            'زراعة',
            'علوم',
        ];

        foreach ($specializations as $spec) {
            Specialization::create(['name' => $spec]);
        }
    }
}
