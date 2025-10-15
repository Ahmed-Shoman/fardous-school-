<?php

namespace Database\Seeders;

use App\Models\SocialResearch;
use App\Models\User;
use Illuminate\Database\Seeder;

class SocialResearchSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(10)->get();

        foreach ($users as $user) {
            SocialResearch::create([
                'user_id' => $user->id,
                'research_date' => fake()->dateTimeBetween('-3 months', 'now'),
                'family_status' => fake()->randomElement(['أسرة مستقرة', 'أسرة مطلقة', 'يتيم أب', 'يتيم أم']),
                'financial_status' => fake()->randomElement(['جيد', 'متوسط', 'ضعيف']),
                'home_condition' => fake()->randomElement(['ممتاز', 'جيد', 'مقبول']),
                'recommendations' => fake()->sentence(15),
            ]);
        }
    }
}
