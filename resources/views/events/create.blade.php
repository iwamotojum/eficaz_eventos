@extends('layouts.app')

@section('title', 'Criar Evento — ' . config('app.name'))

@section('content')
<h1>Criar Evento</h1>

<form method="POST" action="{{ route('events.store') }}" data-validate>
    @csrf

    <div class="form-group">
        <label for="title">Título *</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
    </div>

    <div class="form-group">
        <label for="description">Descrição</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
    </div>

    <div class="form-group">
        <label for="starts_at">Data e hora *</label>
        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}" required>
    </div>

    <div class="form-group">
        <label for="location">Local *</label>
        <input type="text" id="location" name="location" value="{{ old('location') }}" required>
    </div>

    <div class="form-group">
        <label for="capacity">Capacidade (deixe em branco para ilimitado)</label>
        <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}" min="1">
    </div>

    <div class="form-row">
        <a href="{{ route('events.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Criar evento</button>
    </div>
</form>
@endsection
