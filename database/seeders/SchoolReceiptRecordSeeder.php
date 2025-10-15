<?php

namespace Database\Seeders;

use App\Models\SchoolReceiptRecord;
use App\Models\User;
use Illuminate\Database\Seeder;

class SchoolReceiptRecordSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(40)->get();

        foreach ($users as $user) {
            SchoolReceiptRecord::create([
                'user_id' => $user->id,
                'receipt_number' => 'REC' . fake()->unique()->numerify('######'),
                'amount' => fake()->randomFloat(2, 100, 2000),
                'payment_date' => fake()->dateTimeBetween('-3 months', 'now'),
                'payment_method' => fake()->randomElement(['نقدي', 'بطاقة', 'تحويل بنكي']),
                'description' => fake()->sentence(8),
            ]);
        }
    }
}
