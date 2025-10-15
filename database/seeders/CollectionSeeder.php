<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\User;
use Illuminate\Database\Seeder;

class CollectionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(30)->get();

        foreach ($users as $user) {
            for ($i = 0; $i < fake()->numberBetween(1, 3); $i++) {
                Collection::create([
                    'user_id' => $user->id,
                    'national_id' => $user->national_id ?? fake()->numerify('##############'),
                    'payment_status' => fake()->randomElement(['مدفوع', 'غير مدفوع']),
                    'payment_number' => 'PAY' . fake()->numerify('######'),
                    'payment_date' => fake()->dateTimeBetween('-3 months', 'now'),
                    'amount' => fake()->randomFloat(2, 50, 500),
                    'notes' => fake()->optional(0.4)->sentence(8),
                ]);
            }
        }
    }
}
