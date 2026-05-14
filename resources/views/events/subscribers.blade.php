@extends('layouts.app')

@section('title', 'Inscritos — ' . $event->title)

@section('content')
<h1>Inscritos: {{ $event->title }}</h1>
<p>{{ $subscribers->count() }} inscrição(ões)</p>

@if ($subscribers->isEmpty())
    <p>Nenhum inscrito ainda.</p>
@else
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Inscrito em</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subscribers as $sub)
                <tr>
                    <td>{{ $sub->user->name }}</td>
                    <td>{{ $sub->user->email }}</td>
                    <td>{{ $sub->subscribed_at?->format('d/m/Y H:i') ?? $sub->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<div class="btn-group">
    <a href="{{ route('events.show', $event) }}" class="btn btn-secondary">Voltar ao evento</a>
</div>
@endsection
