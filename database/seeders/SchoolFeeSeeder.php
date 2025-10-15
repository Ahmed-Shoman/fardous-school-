<?php

namespace Database\Seeders;

use App\Models\SchoolFee;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchoolFeeSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $amountPounds = fake()->numberBetween(100, 2000);
            
            SchoolFee::create([
                'user_id' => $user->id,
                'grade_id' => $user->grade_id,
                'classroom_id' => $user->classroom_id,
                'national_id' => $user->national_id ?? fake()->numerify('##############'),
                'payment_status' => fake()->randomElement(['مدفوع', 'غير مدفوع', 'مدفوع جزئياً']),
                'receipt_number' => 'REC' . fake()->numerify('######'),
                'receipt_date' => fake()->dateTimeBetween('-3 months', 'now'),
                'amount_pounds' => $amountPounds,
                'amount_piasters' => fake()->numberBetween(0, 99),
                'notes' => fake()->optional(0.3)->sentence(8),
                'academic_year' => '2025/2026',
            ]);
        }
    }
}
