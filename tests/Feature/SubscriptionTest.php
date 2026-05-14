<?php

use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;

it('usuário se inscreve em evento ativo', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->active()->future()->create();

    $this->actingAs($user)
        ->post(route('events.subscribe', $event))
        ->assertRedirect(route('events.show', $event));

    $this->assertDatabaseHas('subscriptions', [
        'user_id' => $user->id,
        'event_id' => $event->id,
    ]);
});

it('segunda inscrição mostra flash de erro de duplicidade', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->active()->future()->create();

    Subscription::factory()->for($user)->for($event)->create();

    $response = $this->actingAs($user)
        ->post(route('events.subscribe', $event));

    $response->assertRedirect();
    $response->assertSessionHasErrors('error');
});

it('inscrição em evento lotado exibe flash de erro', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->active()->future()->create(['capacity' => 1]);

    $other = User::factory()->create();
    Subscription::factory()->for($other)->for($event)->create();

    $response = $this->actingAs($user)
        ->post(route('events.subscribe', $event));

    $response->assertRedirect();
    $response->assertSessionHasErrors('error');
});

it('inscrição em evento cancelado exibe flash de erro', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->future()->create(['status' => 'cancelled']);

    $response = $this->actingAs($user)
        ->post(route('events.subscribe', $event));

    $response->assertRedirect();
    $response->assertSessionHasErrors('error');
});

it('inscrição em evento já iniciado exibe flash de erro', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->active()->create(['starts_at' => now()->subHour()]);

    $response = $this->actingAs($user)
        ->post(route('events.subscribe', $event));

    $response->assertRedirect();
    $response->assertSessionHasErrors('error');
});

it('dono cancela própria inscrição', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->active()->future()->create();
    $subscription = Subscription::factory()->for($user)->for($event)->create();

    $this->actingAs($user)
        ->delete(route('subscriptions.destroy', $subscription))
        ->assertRedirect(route('my-registrations'));

    $this->assertModelMissing($subscription);
});

it('não-dono recebe 403 ao cancelar inscrição alheia', function (): void {
    $owner = User::factory()->create();
    $event = Event::factory()->active()->future()->create();
    $subscription = Subscription::factory()->for($owner)->for($event)->create();

    $other = User::factory()->create();

    $this->actingAs($other)
        ->delete(route('subscriptions.destroy', $subscription))
        ->assertForbidden();
});
