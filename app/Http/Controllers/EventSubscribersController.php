<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventSubscribersController extends Controller
{
    public function index(Event $event): View
    {
        $this->authorize('viewSubscribers', $event);

        $subscribers = $event->subscriptions()->with('user')->get();

        return view('events.subscribers', compact('event', 'subscribers'));
    }
}
