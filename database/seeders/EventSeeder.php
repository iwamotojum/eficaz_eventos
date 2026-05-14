<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $creator1 = User::where('email', 'creator1@example.com')->firstOrFail();
        $creator2 = User::where('email', 'creator2@example.com')->firstOrFail();
        $attendee = User::where('email', 'attendee@example.com')->firstOrFail();

        // 1. Futuro, ativo, sem capacity
        Event::factory()->for($creator1, 'creator')->future()->active()->create([
            'title' => 'Conferência de Tecnologia',
            'description' => 'Evento aberto sem limite de vagas.',
            'location' => 'São Paulo',
        ]);

        // 2. Futuro, ativo, capacity 5, lotado
        $full = Event::factory()->for($creator1, 'creator')->future()->active()->withCapacity(5)->create([
            'title' => 'Workshop de Laravel (lotado)',
            'description' => 'Workshop com vagas limitadas — todas preenchidas.',
            'location' => 'Rio de Janeiro',
        ]);
        Subscription::factory()->count(5)->for($full)->create();

        // 3. Futuro, ativo, capacity 20, com 3 inscrições
        $partial = Event::factory()->for($creator1, 'creator')->future()->active()->withCapacity(20)->create([
            'title' => 'Hackathon Aberto',
            'description' => 'Hackathon com vagas disponíveis.',
            'location' => 'Belo Horizonte',
        ]);
        Subscription::factory()->count(3)->for($partial)->create();

        // 4. Futuro, cancelado
        Event::factory()->for($creator2, 'creator')->future()->cancelled()->create([
            'title' => 'Meetup de Python (cancelado)',
            'description' => 'Evento cancelado pelo organizador.',
            'location' => 'Curitiba',
        ]);

        // 5. Passado (para testar EventAlreadyStartedException)
        Event::factory()->for($creator2, 'creator')->past()->active()->create([
            'title' => 'Seminário de Segurança',
            'description' => 'Evento já encerrado.',
            'location' => 'Porto Alegre',
        ]);

        // 6. Futuro, ativo, sem capacity, attendee já inscrito (para testar duplicidade)
        $withAttendee = Event::factory()->for($creator1, 'creator')->future()->active()->create([
            'title' => 'Palestra de Clean Code',
            'description' => 'Attendee já possui inscrição neste evento.',
            'location' => 'Florianópolis',
        ]);
        Subscription::factory()->for($withAttendee)->for($attendee)->create();
    }
}
