@extends('layouts.admin')

@section('content')
@php($field = '')

<h1>Categories</h1>

@if ($errors->any())
    <p class="flash">{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('admin.categories.store') }}" class="row gap">
    @csrf
    <label>English name
        <input name="name_en" required maxlength="60" value="{{ old('name_en') }}">
    </label>
    <label>Khmer name (optional)
        <input name="name_km" maxlength="60" value="{{ old('name_km') }}">
    </label>
    <button type="submit" class="btn">Add category</button>
</form>

<input type="search" placeholder="Type a category name" aria-label="Find category" class="gap"
       oninput="document.querySelectorAll('[data-name]').forEach(row => row.style.display = row.dataset.name.includes(this.value.trim().toLowerCase()) ? '' : 'none')">

@foreach (\App\Models\Category::groups() as $group => $items)
<h2 class="gap">{{ $group === 'khmer' ? 'Khmer' : 'General Knowledge' }}</h2>
<div class="stack gap">
    @foreach ($items as $slug => $name)
        <div data-name="{{ \Illuminate\Support\Str::lower($name) }}" class="item between">
            <a href="{{ route('admin.questions.index', ['category' => $slug]) }}">
                {{ $name }}
                <span class="muted">({{ $counts[$slug] ?? 0 }} questions)</span>
            </a>
            @if ($category = $custom->get($slug))
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="link red">Delete</button>
                </form>
            @else
                <span class="muted">Built-in</span>
            @endif
        </div>
    @endforeach
</div>
@endforeach
@endsection
