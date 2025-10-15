<?php

namespace Database\Seeders;

use App\Models\FatherOrphan;
use App\Models\User;
use Illuminate\Database\Seeder;

class FatherOrphanSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(5)->get();

        foreach ($users as $user) {
            FatherOrphan::create([
                'user_id' => $user->id,
                'father_death_date' => fake()->dateTimeBetween('-10 years', '-1 year'),
                'guardian_name' => fake()->name(),
                'guardian_relation' => fake()->randomElement(['الأم', 'الجد', 'العم', 'الخال']),
                'guardian_phone' => fake()->numerify('01#########'),
                'support_received' => fake()->boolean(60),
            ]);
        }
    }
}
