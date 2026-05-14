@props(['messages'])

@if ($messages)
    <ul {{ $attributes }}>
        @foreach ((array) $messages as $message)
            <li class="error">{{ $message }}</li>
        @endforeach
    </ul>
@endif
