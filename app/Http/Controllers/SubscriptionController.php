<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $service) {}

    public function store(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();
        assert($user instanceof User);

        $this->service->subscribe($user, $event);

        return redirect()->route('events.show', $event)
            ->with('success', 'Inscrição realizada com sucesso.');
    }

    public function destroy(Request $request, Subscription $subscription): RedirectResponse
    {
        $this->authorize('delete', $subscription);

        $user = $request->user();
        assert($user instanceof User);

        $this->service->cancel($user, $subscription);

        return redirect()->route('my-registrations')
            ->with('success', 'Inscrição cancelada com sucesso.');
    }
}
