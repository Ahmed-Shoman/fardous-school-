<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['title' => 'حفل بداية العام الدراسي', 'date' => '2025-09-01'],
            ['title' => 'يوم المعلم', 'date' => '2025-10-05'],
            ['title' => 'احتفالية الطفولة', 'date' => '2025-11-20'],
            ['title' => 'المعرض السنوي', 'date' => '2025-12-15'],
            ['title' => 'يوم الرياضة', 'date' => '2026-01-10'],
        ];

        foreach ($events as $event) {
            Event::create([
                'title' => $event['title'],
                'description' => fake()->sentence(15),
                'event_date' => $event['date'],
                'image' => null,
            ]);
        }
    }
}
