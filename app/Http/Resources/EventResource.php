<?php

namespace App\Http\Resources;

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Event */
class EventResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $creator = $this->creator;
        assert($creator instanceof User);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'location' => $this->location,
            'capacity' => $this->capacity,
            'status' => $this->status,
            'subscribers_count' => $this->subscriptions_count ?? 0,
            'creator' => [
                'id' => $creator->id,
                'name' => $creator->name,
            ],
        ];
    }
}
