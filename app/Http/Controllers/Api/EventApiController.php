<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $events = Event::query()
            ->with('creator')
            ->withCount('subscriptions')
            ->orderBy('starts_at')
            ->paginate(15);

        return EventResource::collection($events);
    }
}
