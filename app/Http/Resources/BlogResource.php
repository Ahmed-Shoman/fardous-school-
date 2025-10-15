<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'slug'        => $this->slug,
            'thumbnail'   => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'images'      => $this->images ? collect($this->images)->map(fn ($img) => asset('storage/' . $img)) : [],
            'status'      => $this->status,
            'is_active'   => $this->is_active,
            'published_at'=> $this->published_at,
        ];
    }
}
