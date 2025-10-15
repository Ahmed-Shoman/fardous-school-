<?php

namespace Database\Seeders;

use App\Models\Meal;
use Illuminate\Database\Seeder;

class MealSeeder extends Seeder
{
    public function run(): void
    {
        $meals = [
            ['day' => 'الأحد', 'meal' => 'أرز، دجاج، سلطة'],
            ['day' => 'الاثنين', 'meal' => 'مكرونة، لحمة، خضار'],
            ['day' => 'الثلاثاء', 'meal' => 'أرز، سمك، فواكه'],
            ['day' => 'الأربعاء', 'meal' => 'كشري، سلطة، عصير'],
            ['day' => 'الخميس', 'meal' => 'بطاطس، دجاج محمر، خبز'],
        ];

        foreach ($meals as $meal) {
            Meal::create([
                'day' => $meal['day'],
                'meal_description' => $meal['meal'],
                'date' => now(),
            ]);
        }
    }
}
