<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+6 months'),
            'location' => fake()->city(),
            'capacity' => null,
            'status' => 'active',
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function future(): static
    {
        return $this->state([
            'starts_at' => fake()->dateTimeBetween('+1 day', '+6 months'),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => 'cancelled']);
    }

    public function past(): static
    {
        return $this->state([
            'starts_at' => fake()->dateTimeBetween('-6 months', '-1 day'),
        ]);
    }

    public function withCapacity(int $capacity): static
    {
        return $this->state(['capacity' => $capacity]);
    }

    public function full(): static
    {
        return $this->afterCreating(function (Event $event) {
            $capacity = $event->capacity ?? 5;
            Subscription::factory()
                ->count($capacity)
                ->for($event)
                ->create();
        });
    }
}
