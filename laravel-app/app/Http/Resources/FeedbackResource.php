<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeedbackResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'message'    => $this->message,
            'status'     => $this->status,
            'is_urgent'  => $this->is_urgent,
            'meta'       => $this->meta,
            'category'   => new CategoryResource($this->whenLoaded('category')),
            'tags'       => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')),
            'notes'      => NoteResource::collection($this->whenLoaded('notes')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
