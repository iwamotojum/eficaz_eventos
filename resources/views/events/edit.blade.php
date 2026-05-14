@extends('layouts.app')

@section('title', 'Editar Evento — ' . config('app.name'))

@section('content')
<h1>Editar: {{ $event->title }}</h1>

<form method="POST" action="{{ route('events.update', $event) }}" data-validate>
    @csrf
    @method('PATCH')

    <div class="form-group">
        <label for="title">Título *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required>
    </div>

    <div class="form-group">
        <label for="description">Descrição</label>
        <textarea id="description" name="description">{{ old('description', $event->description) }}</textarea>
    </div>

    <div class="form-group">
        <label for="starts_at">Data e hora *</label>
        <input type="datetime-local"
               id="starts_at"
               name="starts_at"
               value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}"
               required>
    </div>

    <div class="form-group">
        <label for="location">Local *</label>
        <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" required>
    </div>

    <div class="form-group">
        <label for="capacity">Capacidade (deixe em branco para ilimitado)</label>
        <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $event->capacity) }}" min="1">
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="active"    {{ old('status', $event->status) === 'active'    ? 'selected' : '' }}>Ativo</option>
            <option value="cancelled" {{ old('status', $event->status) === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
        </select>
    </div>

    <div class="form-row">
        <a href="{{ route('events.show', $event) }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Salvar alterações</button>
    </div>
</form>
@endsection
