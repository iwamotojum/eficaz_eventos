@extends('layouts.app')

@section('title', $event->title . ' — ' . config('app.name'))

@section('content')
@php
    $subscriptionCount = $event->subscriptions()->count();
    $vagasRestantes    = $event->capacity === null ? null : max(0, $event->capacity - $subscriptionCount);
    $userSubscription  = auth()->check()
        ? $event->subscriptions()->where('user_id', auth()->id())->first()
        : null;
    $isCreator         = auth()->check() && auth()->id() === $event->user_id;
    $canSubscribe      = auth()->check()
        && !$userSubscription
        && !$isCreator
        && !$event->hasStarted()
        && !$event->isCancelled()
        && !$event->isFull();
@endphp

<div class="event-detail">
    <h1>{{ $event->title }}</h1>

    <p class="meta">
        Criado por <strong>{{ $event->creator->name }}</strong>
        &bull;
        {{ $event->starts_at->format('d/m/Y \à\s H:i') }}
        &bull;
        {{ $event->location }}
        &bull;
        @if ($event->status === 'cancelled')
            <span class="badge badge-cancelled">Cancelado</span>
        @elseif ($event->isFull())
            <span class="badge badge-full">Lotado</span>
        @else
            <span class="badge badge-active">Ativo</span>
        @endif
    </p>

    @if ($event->description)
        <div class="description">
            <p>{{ $event->description }}</p>
        </div>
    @endif

    <p class="vagas-info">
        Vagas:
        <span id="vagas-restantes"
              data-event-id="{{ $event->id }}"
              data-vagas="{{ $vagasRestantes ?? 'ilimitado' }}">
            @if ($vagasRestantes === null)
                ilimitado
            @else
                {{ $vagasRestantes }} de {{ $event->capacity }}
            @endif
        </span>
        &bull;
        {{ $subscriptionCount }} inscrição(ões)
    </p>

    <div class="btn-group">
        {{-- Inscrever-se --}}
        @if ($canSubscribe)
            <form method="POST" action="{{ route('events.subscribe', $event) }}">
                @csrf
                <button type="submit" class="btn btn-primary">Inscrever-se</button>
            </form>
        @endif

        {{-- Cancelar inscrição --}}
        @if ($userSubscription)
            <form method="POST"
                  action="{{ route('subscriptions.destroy', $userSubscription) }}"
                  data-confirm="Cancelar sua inscrição neste evento?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Cancelar inscrição</button>
            </form>
        @endif

        {{-- Ações do criador --}}
        @if ($isCreator)
            <a href="{{ route('events.edit', $event) }}" class="btn btn-secondary">Editar</a>
            <a href="{{ route('events.subscribers', $event) }}" class="btn btn-secondary">Ver inscritos</a>
            <form method="POST"
                  action="{{ route('events.destroy', $event) }}"
                  data-confirm="Excluir o evento &quot;{{ $event->title }}&quot;? Esta ação não pode ser desfeita.">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Excluir evento</button>
            </form>
        @endif

        <a href="{{ route('events.index') }}" class="btn btn-secondary">Voltar</a>
    </div>

    @guest
        <p style="margin-top:1rem;font-size:.9rem">
            <a href="{{ route('login') }}">Entre</a> para se inscrever.
        </p>
    @endguest
</div>
@endsection
