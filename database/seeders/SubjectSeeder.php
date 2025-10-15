<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     
        Subject::query()->delete();
        
        $subjects = [
            ['name' => 'اللغة العربية', 'code' => 'AR'],
            ['name' => 'اللغة الإنجليزية', 'code' => 'EN'],
            ['name' => 'الرياضيات', 'code' => 'MATH'],
            ['name' => 'العلوم', 'code' => 'SCI'],
            ['name' => 'الدراسات الاجتماعية', 'code' => 'SOC'],
            ['name' => 'التربية الدينية (إسلامية)', 'code' => 'REL_ISL'],
            ['name' => 'التربية الدينية (مسيحية)', 'code' => 'REL_CHR'],
            ['name' => 'التربية الفنية', 'code' => 'ART'],
            ['name' => 'التربية الرياضية', 'code' => 'PE'],
            ['name' => 'التربية الموسيقية', 'code' => 'MUS'],
            ['name' => 'الحاسب الآلي', 'code' => 'CS'],
            ['name' => 'اللغة الفرنسية', 'code' => 'FR'],
            ['name' => 'اللغة الألمانية', 'code' => 'DE'],
            ['name' => 'الجبر', 'code' => 'ALG'],
            ['name' => 'الهندسة', 'code' => 'GEO'],
            ['name' => 'حساب المثلثات', 'code' => 'TRIG'],
            ['name' => 'الفيزياء', 'code' => 'PHY'],
            ['name' => 'الكيمياء', 'code' => 'CHEM'],
            ['name' => 'الأحياء', 'code' => 'BIO'],
            ['name' => 'الجيولوجيا', 'code' => 'GEOL'],
            ['name' => 'التاريخ', 'code' => 'HIST'],
            ['name' => 'الجغرافيا', 'code' => 'GEOG'],
            ['name' => 'الفلسفة والمنطق', 'code' => 'PHIL'],
            ['name' => 'علم النفس والاجتماع', 'code' => 'PSY'],
            ['name' => 'الاقتصاد', 'code' => 'ECON'],
            ['name' => 'الإحصاء', 'code' => 'STAT'],
            ['name' => 'الميكانيكا', 'code' => 'MECH'],
            ['name' => 'الديناميكا', 'code' => 'DYN'],
            ['name' => 'الاستاتيكا', 'code' => 'STAT_M'],
            ['name' => 'علم الاجتماع', 'code' => 'SOC_SCI'],
            ['name' => 'الاقتصاد المنزلي', 'code' => 'HOME_EC'],
            ['name' => 'التربية الزراعية', 'code' => 'AGR'],
            ['name' => 'التربية الصناعية', 'code' => 'IND'],
            ['name' => 'التربية التجارية', 'code' => 'COM'],
            ['name' => 'المكتبة', 'code' => 'LIB'],
            ['name' => 'الأنشطة', 'code' => 'ACT'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
