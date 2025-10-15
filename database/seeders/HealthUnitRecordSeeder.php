<?php

namespace Database\Seeders;

use App\Models\HealthUnitRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class HealthUnitRecordSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::with(['grade', 'classroom'])->take(50)->get();

        $branches = ['الفرع الأول', 'الفرع الثاني', 'الفرع الرئيسي'];
        $medicalAreas = ['المنطقة الطبية الأولى', 'المنطقة الطبية الثانية', 'المنطقة الطبية الثالثة'];
        $registrationPlaces = ['مكتب الصحة الأول', 'مكتب الصحة الثاني', 'المركز الصحي'];
        $clinics = ['عيادة الفردوس', 'عيادة المنصورة', 'عيادة السلام'];
        $massResults = ['طبيعي', 'زيادة وزن', 'نقص وزن'];
        $referralResults = ['سلبي', 'إيجابي'];

        foreach ($users as $user) {
            if (!$user->grade_id || !$user->classroom_id) continue;

            HealthUnitRecord::create([
                'user_id' => $user->id,
                'grade_id' => $user->grade_id,
                'classroom_id' => $user->classroom_id,
                'national_id' => $user->national_id ?? fake()->numerify('##############'),
                'parent_phone' => $user->father_phone ?? fake()->numerify('01#########'),
                
                'branch' => fake()->randomElement($branches),
                'medical_area' => fake()->randomElement($medicalAreas),
                'registration_place' => fake()->randomElement($registrationPlaces),
                'linked_clinic_name' => fake()->randomElement($clinics),
                'school_survey_date' => fake()->dateTimeBetween('-3 months', 'now'),
                
                // نتائج البحث
                'hemoglobin' => fake()->randomFloat(2, 10.5, 15.5),
                'weight' => fake()->randomFloat(2, 25, 65),
                'height' => fake()->randomFloat(2, 110, 165),
                
                // نتائج التسجيل
                'mass_result' => fake()->randomElement($massResults),
                'is_negative' => fake()->boolean(70),
                'is_positive' => fake()->boolean(30),
                
                // الإحالة للعيادة
                'referral_date' => fake()->optional(0.3)->dateTimeBetween('-2 months', 'now'),
                'previous_visit' => fake()->optional(0.3)->sentence(10),
                'referral_result' => fake()->optional(0.3)->randomElement($referralResults),
                
                'notes' => fake()->optional(0.4)->sentence(15),
            ]);
        }
    }
}
