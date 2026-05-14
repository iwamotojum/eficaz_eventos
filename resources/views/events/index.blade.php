@extends('layouts.app')

@section('title', 'Eventos — ' . config('app.name'))

@section('content')
<h1>Eventos</h1>

<div class="filter-bar">
    <input id="event-filter" type="text" placeholder="Filtrar por título ou local">
</div>

@if ($events->isEmpty())
    <p>Nenhum evento cadastrado.</p>
@else
    <ul class="event-list">
        @foreach ($events as $event)
            @php
                $vagas = $event->capacity === null
                    ? 'ilimitado'
                    : max(0, $event->capacity - $event->subscriptions()->count()) . ' vaga(s)';

                $badge = match($event->status) {
                    'cancelled' => ['label' => 'Cancelado', 'class' => 'badge-cancelled'],
                    default     => $event->isFull()
                        ? ['label' => 'Lotado',    'class' => 'badge-full']
                        : ['label' => 'Ativo',     'class' => 'badge-active'],
                };
            @endphp
            <li data-filter="{{ strtolower($event->title . ' ' . $event->location) }}">
                <div class="event-card">
                    <div class="event-card-body">
                        <h2>
                            <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                        </h2>
                        <p class="event-card-meta">
                            {{ $event->starts_at->format('d/m/Y H:i') }}
                            &mdash;
                            {{ $event->location }}
                        </p>
                    </div>
                    <div class="event-card-aside">
                        <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        <p class="event-card-meta" style="margin-top:.5rem">{{ $vagas }}</p>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

    <div class="pagination">
        {{ $events->links() }}
    </div>
@endif
@endsection
