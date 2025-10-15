<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinalResultResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'subject_id' => $this->subject_id,
            'subject_name' => $this->subject?->name,
            'total_score' => $this->total_evaluation ?? 0,
            'status' => $this->status ?? 'لم يتم التقييم',
            'result' => $this->result ?? '-',
        ];
    }

    private function getGrade(): string
    {
        $score = $this->total_evaluation ?? 0;

        if ($score >= 85) {
            return 'ممتاز';
        } elseif ($score >= 75) {
            return 'جيد جداً';
        } elseif ($score >= 65) {
            return 'جيد';
        } elseif ($score >= 50) {
            return 'مقبول';
        } else {
            return 'ضعيف';
        }
    }
}
