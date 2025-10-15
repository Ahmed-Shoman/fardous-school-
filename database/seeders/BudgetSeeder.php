<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $grades = Grade::all();
        
        foreach ($grades as $grade) {
            Budget::create([
                'grade_id' => $grade->id,
                'عدد_الفصول' => fake()->numberBetween(1, 4),
                'بنين' => fake()->numberBetween(40, 80),
                'بنات' => fake()->numberBetween(40, 80),
                'مسلم' => fake()->numberBetween(70, 150),
                'مسيحي' => fake()->numberBetween(5, 20),
                'ناجحة_ومنقولة' => fake()->numberBetween(100, 150),
                'مستجد' => fake()->numberBetween(10, 30),
                'راسب' => fake()->numberBetween(0, 10),
                'منقطع' => fake()->numberBetween(0, 5),
                'موقوف_القيد' => fake()->numberBetween(0, 3),
                'ناجح_دور_ثاني' => fake()->numberBetween(0, 10),
                'معاد_القيد' => fake()->numberBetween(0, 5),
                'المحولين_من_المدرسة' => fake()->numberBetween(0, 5),
                'المحولين_الى_المدرسة' => fake()->numberBetween(0, 5),
                'ايتام_الاب' => fake()->numberBetween(0, 10),
                'الوافدون' => fake()->numberBetween(0, 5),
                'الدمج' => fake()->numberBetween(0, 3),
                'منقول_بالقانون' => fake()->numberBetween(0, 5),
                'الجملة' => fake()->numberBetween(100, 200),
            ]);
        }
    }
}
