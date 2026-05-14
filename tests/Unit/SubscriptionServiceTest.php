<?php

use App\Exceptions\DuplicateSubscriptionException;
use App\Exceptions\EventAlreadyStartedException;
use App\Exceptions\EventFullException;
use App\Exceptions\EventNotActiveException;
use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->service = new SubscriptionService;
    $this->user = User::factory()->create();
});

it('inscreve usuário em evento ativo futuro com vagas', function () {
    $event = Event::factory()->create([
        'status' => 'active',
        'starts_at' => now()->addDay(),
        'capacity' => 10,
    ]);

    $subscription = $this->service->subscribe($this->user, $event);

    expect($subscription)->toBeInstanceOf(Subscription::class)
        ->and($subscription->user_id)->toBe($this->user->id)
        ->and($subscription->event_id)->toBe($event->id)
        ->and($subscription->subscribed_at)->not->toBeNull();
});

it('não permite inscrição duplicada', function () {
    $event = Event::factory()->create([
        'status' => 'active',
        'starts_at' => now()->addDay(),
    ]);

    $this->service->subscribe($this->user, $event);

    expect(fn () => $this->service->subscribe($this->user, $event))
        ->toThrow(DuplicateSubscriptionException::class);
});

it('não permite inscrição em evento lotado', function () {
    $event = Event::factory()->create([
        'status' => 'active',
        'starts_at' => now()->addDay(),
        'capacity' => 1,
    ]);

    $other = User::factory()->create();
    $this->service->subscribe($other, $event);

    expect(fn () => $this->service->subscribe($this->user, $event))
        ->toThrow(EventFullException::class);
});

it('não permite inscrição em evento cancelado', function () {
    $event = Event::factory()->create([
        'status' => 'cancelled',
        'starts_at' => now()->addDay(),
    ]);

    expect(fn () => $this->service->subscribe($this->user, $event))
        ->toThrow(EventNotActiveException::class);
});

it('não permite inscrição em evento já iniciado', function () {
    $event = Event::factory()->create([
        'status' => 'active',
        'starts_at' => now()->subHour(),
    ]);

    expect(fn () => $this->service->subscribe($this->user, $event))
        ->toThrow(EventAlreadyStartedException::class);
});

it('cancela inscrição existente', function () {
    $event = Event::factory()->create([
        'status' => 'active',
        'starts_at' => now()->addDay(),
    ]);

    $subscription = $this->service->subscribe($this->user, $event);

    $this->service->cancel($this->user, $subscription);

    expect(Subscription::find($subscription->id))->toBeNull();
});

it('capacity nula permite inscrições ilimitadas', function () {
    $event = Event::factory()->create([
        'status' => 'active',
        'starts_at' => now()->addDay(),
        'capacity' => null,
    ]);

    User::factory()->count(5)->create()->each(function (User $u) use ($event) {
        $this->service->subscribe($u, $event);
    });

    $subscription = $this->service->subscribe($this->user, $event);

    expect($subscription)->toBeInstanceOf(Subscription::class);
});
