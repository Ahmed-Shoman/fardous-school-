<?php

namespace Database\Seeders;

use App\Models\GenderStatistic;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class GenderStatisticSeeder extends Seeder
{
    public function run(): void
    {
        $grades = Grade::all();

        foreach ($grades as $grade) {
            GenderStatistic::create([
                'grade_id' => $grade->id,
                'male_count' => fake()->numberBetween(50, 100),
                'female_count' => fake()->numberBetween(50, 100),
                'academic_year' => '2025/2026',
            ]);
        }
    }
}
