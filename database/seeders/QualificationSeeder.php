<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Qualification;

class QualificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // حذف المؤهلات القديمة
        Qualification::query()->delete();
        
        $qualifications = [
            'بكالوريوس علوم وتربية',
            'بكالوريوس آداب وتربية',
            'بكالوريوس تربية رياضية',
            'بكالوريوس تربية فنية',
            'بكالوريوس تربية موسيقية',
            'بكالوريوس علوم',
            'بكالوريوس آداب',
            'بكالوريوس هندسة',
            'بكالوريوس طب',
            'بكالوريوس صيدلة',
            'بكالوريوس حقوق',
            'بكالوريوس تجارة',
            'بكالوريوس زراعة',
            'بكالوريوس طب بيطري',
            'بكالوريوس حاسبات ومعلومات',
            'ليسانس آداب',
            'ليسانس حقوق',
            'ليسانس دار علوم',
            'دبلوم معلمين',
            'دبلوم معلمات',
            'ماجستير تربية',
            'ماجستير علوم',
            'ماجستير آداب',
            'دكتوراه تربية',
            'دكتوراه علوم',
            'دكتوراه آداب',
        ];

        foreach ($qualifications as $qualification) {
            Qualification::create(['name' => $qualification]);
        }
    }
}
