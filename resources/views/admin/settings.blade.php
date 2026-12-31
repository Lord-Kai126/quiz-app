@extends('layouts.admin')

@section('content')
<h1>Settings</h1>

<form method="POST" action="{{ route('admin.settings.update') }}" class="narrow gap stack">
    @csrf
    @method('PUT')

    <p class="muted">Time players get for each question, in seconds (5 to 120).</p>

    @foreach (['timer_en' => ['English', $timer_en], 'timer_km' => ['Khmer', $timer_km]] as $name => [$label, $current])
        <div>
            <label for="{{ $name }}" class="block">{{ $label }} timer (seconds)</label>
            <input id="{{ $name }}" name="{{ $name }}" type="number" min="5" max="120" required
                   value="{{ old($name, $current) }}"
                   class="short">
            @error($name) <p class="err">{{ $message }}</p> @enderror
        </div>
    @endforeach

    <button type="submit" class="btn">Save</button>
</form>
@endsection
