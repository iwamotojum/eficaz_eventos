<?php

use App\Models\Event;
use App\Models\User;

it('guest vê lista de eventos', function (): void {
    Event::factory()->count(3)->create();

    $this->get(route('events.index'))->assertOk();
});

it('guest vê detalhe de evento', function (): void {
    $event = Event::factory()->create();

    $this->get(route('events.show', $event))->assertOk();
});

it('criador edita próprio evento', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->for($user, 'creator')->create();

    $this->actingAs($user)
        ->get(route('events.edit', $event))
        ->assertOk();
});

it('não-criador recebe 403 ao editar evento', function (): void {
    $event = Event::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($other)
        ->get(route('events.edit', $event))
        ->assertForbidden();
});

it('criador atualiza próprio evento', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->for($user, 'creator')->create();

    $payload = [
        'title' => 'Título atualizado',
        'description' => 'Descrição nova',
        'starts_at' => now()->addDays(10)->format('Y-m-d H:i:s'),
        'location' => 'Local X',
        'capacity' => null,
        'status' => 'active',
    ];

    $this->actingAs($user)
        ->put(route('events.update', $event), $payload)
        ->assertRedirect(route('events.show', $event));

    expect($event->fresh()->title)->toBe('Título atualizado');
});

it('não-criador recebe 403 ao deletar evento', function (): void {
    $event = Event::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($other)
        ->delete(route('events.destroy', $event))
        ->assertForbidden();
});

it('criador deleta próprio evento', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->for($user, 'creator')->create();

    $this->actingAs($user)
        ->delete(route('events.destroy', $event))
        ->assertRedirect(route('events.index'));

    $this->assertModelMissing($event);
});

it('criador acessa lista de inscritos', function (): void {
    $user = User::factory()->create();
    $event = Event::factory()->for($user, 'creator')->create();

    $this->actingAs($user)
        ->get(route('events.subscribers', $event))
        ->assertOk();
});

it('não-criador recebe 403 em subscribers', function (): void {
    $event = Event::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($other)
        ->get(route('events.subscribers', $event))
        ->assertForbidden();
});
