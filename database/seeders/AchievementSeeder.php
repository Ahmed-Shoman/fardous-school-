<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            ['title' => 'المركز الأول في مسابقة القرآن الكريم', 'description' => 'حصلت المدرسة على المركز الأول على مستوى المحافظة'],
            ['title' => 'جائزة التميز في الأنشطة الرياضية', 'description' => 'تكريم الفريق الرياضي للمدرسة'],
            ['title' => 'المركز الثاني في الأولمبياد الرياضي', 'description' => 'إنجاز رياضي متميز'],
            ['title' => 'جائزة النظافة والبيئة', 'description' => 'تقدير جهود المدرسة في النظافة'],
        ];

        foreach ($achievements as $achievement) {
            Achievement::create([
                'title' => $achievement['title'],
                'description' => $achievement['description'],
                'image' => null,
            ]);
        }
    }
}
