<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimetableResource extends JsonResource
{
    public function toArray($request): array
    {
        $days = $this->days->map(function ($day) {
            return [
                'day' => $day->day,
                'periods' => $day->periods->map(function ($period) {
                    return [
                        'time' => $period->start_time . ' - ' . $period->end_time,
                        'subject' => $period->subject?->name,
                    ];
                }),
            ];
        });

        return [
            'rows' => $days
        ];
    }
}
