<?php

namespace App\Services;

use App\Exceptions\DuplicateSubscriptionException;
use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\EventFullException;
use App\Exceptions\EventNotActiveException;
use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\QueryException;

class SubscriptionService
{
    public function subscribe(User $user, Event $event): Subscription
    {
        if ($event->isCancelled()) {
            throw new EventNotActiveException;
        }

        if ($event->hasStarted()) {
            throw new EventAlreadyStartedException;
        }

        if ($event->isFull()) {
            throw new EventFullException;
        }

        try {
            return Subscription::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'subscribed_at' => now(),
            ]);
        } catch (QueryException $e) {
            // unique violation (user_id, event_id) — protege contra race condition
            if (str_contains($e->getMessage(), '1062') || str_contains($e->getMessage(), 'UNIQUE constraint failed')) {
                throw new DuplicateSubscriptionException;
            }

            throw $e;
        }
    }

    public function cancel(User $user, Subscription $subscription): void
    {
        $subscription->delete();
    }
}
