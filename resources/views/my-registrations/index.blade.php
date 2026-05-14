@extends('layouts.app')

@section('title', 'Minhas Inscrições — ' . config('app.name'))

@section('content')
<h1>Minhas Inscrições</h1>

@if ($subscriptions->isEmpty())
    <p>Você não tem inscrições. <a href="{{ route('events.index') }}">Ver eventos</a>.</p>
@else
    <ul class="event-list">
        @foreach ($subscriptions as $sub)
            <li>
                <div class="event-card">
                    <div class="event-card-body">
                        <h2>
                            <a href="{{ route('events.show', $sub->event) }}">{{ $sub->event->title }}</a>
                        </h2>
                        <p class="event-card-meta">
                            {{ $sub->event->starts_at->format('d/m/Y H:i') }}
                            &mdash;
                            {{ $sub->event->location }}
                        </p>
                        <p class="event-card-meta">
                            Inscrito em: {{ ($sub->subscribed_at ?? $sub->created_at)->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    <div class="event-card-aside">
                        @if (!$sub->event->hasStarted())
                            <form method="POST"
                                  action="{{ route('subscriptions.destroy', $sub) }}"
                                  data-confirm="Cancelar inscrição em &quot;{{ $sub->event->title }}&quot;?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Cancelar</button>
                            </form>
                        @else
                            <span class="badge badge-full">Encerrado</span>
                        @endif
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@endif
@endsection
