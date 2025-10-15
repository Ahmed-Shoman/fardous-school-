<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stage;

class StageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // حذف المراحل القديمة
        Stage::query()->delete();
        
        $stages = [
            ['stage_name' => 'المرحلة الابتدائية'],
            ['stage_name' => 'المرحلة الإعدادية'],
            ['stage_name' => 'المرحلة الثانوية'],
        ];

        foreach ($stages as $stage) {
            Stage::create($stage);
        }
    }
}
