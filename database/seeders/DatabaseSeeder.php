<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // database/seeders/DatabaseSeeder.php

        $this->call([
            StageSeeder::class,
            GradeSeeder::class,
            ClassroomSeeder::class,
            SubjectSeeder::class,
            QualificationSeeder::class,
            SpecializationSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            TeacherSeeder::class,
            DailyAbsenceSeeder::class,
            TimetableSeeder::class,
            AchievementSeeder::class,
            EventSeeder::class,
            BlogSeeder::class,
        ]);
    }
}
