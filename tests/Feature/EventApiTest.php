<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('retorna 200 sem autenticação', function (): void {
    $this->getJson('/api/events')->assertOk();
});

it('retorna estrutura JSON correta', function (): void {
    $user = User::factory()->create();
    Event::factory()->for($user, 'creator')->create();

    $this->getJson('/api/events')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'title',
                    'description',
                    'starts_at',
                    'location',
                    'capacity',
                    'status',
                    'subscribers_count',
                    'creator' => ['id', 'name'],
                ],
            ],
            'links',
            'meta',
        ]);
});

it('subscribers_count reflete número real de inscrições', function (): void {
    $creator = User::factory()->create();
    $event = Event::factory()->for($creator, 'creator')->create();
    User::factory()->count(3)->create()->each(
        fn (User $subscriber) => Subscription::factory()->for($event)->for($subscriber)->create()
    );

    $this->getJson('/api/events')
        ->assertOk()
        ->assertJsonPath('data.0.subscribers_count', 3);
});

it('retorna eventos paginados com chaves data, links e meta', function (): void {
    $user = User::factory()->create();
    Event::factory()->count(5)->for($user, 'creator')->create();

    $response = $this->getJson('/api/events')->assertOk();

    expect($response->json('data'))->toBeArray()->toHaveCount(5);
    expect($response->json('meta.total'))->toBe(5);
    expect($response->json('links'))->toHaveKeys(['first', 'last', 'prev', 'next']);
});
