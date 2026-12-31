@extends('layouts.admin')

@section('content')
<h1>Deleted questions ({{ $questions->total() }})</h1>

@if ($errors->any())
    <p class="flash">{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('admin.questions.trash.update') }}" class="gap">
    @csrf
    <label class="row">
        <input type="checkbox" onchange="this.form.querySelectorAll('input[name=&quot;selected[]&quot;]').forEach(box => box.checked = this.checked)">
        Select all on this page
    </label>

    <div class="stack gap">
        @forelse ($questions as $item)
            <label class="item row">
                <input type="checkbox" name="selected[]" value="{{ $item->id }}">
                <span>{{ $item->getRawOriginal('question') }}
                    <span class="block muted">{{ config('quiz.categories.'.$item->category.'.en', $item->category) }}</span>
                </span>
            </label>
        @empty
            <p class="muted">Nothing here.</p>
        @endforelse
    </div>

    <div class="row gap">
        <button type="submit" name="action" value="restore" class="btn">Restore selected</button>
        <button type="submit" name="action" value="remove" onclick="return confirm('Delete these for good? This cannot be undone.')"
                class="btn danger">Delete forever</button>
    </div>
</form>

<div class="gap">{{ $questions->links('admin.pages') }}</div>
@endsection
