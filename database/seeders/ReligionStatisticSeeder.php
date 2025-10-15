<?php

namespace Database\Seeders;

use App\Models\ReligionStatistic;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class ReligionStatisticSeeder extends Seeder
{
    public function run(): void
    {
        $grades = Grade::all();

        foreach ($grades as $grade) {
            ReligionStatistic::create([
                'grade_id' => $grade->id,
                'muslim_count' => fake()->numberBetween(80, 150),
                'christian_count' => fake()->numberBetween(10, 30),
                'other_count' => fake()->numberBetween(0, 5),
                'academic_year' => '2025/2026',
            ]);
        }
    }
}
