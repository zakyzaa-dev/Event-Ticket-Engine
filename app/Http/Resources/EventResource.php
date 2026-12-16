<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $registered = $this->participants()->count();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'max_capacity' => $this->max_capacity,
            'available_slots' => max(0, $this->max_capacity - $registered),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'participants' => ParticipantResource::collection($this->whenLoaded('participants')),
        ];
    }
}
