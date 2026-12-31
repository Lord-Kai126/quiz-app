@extends('layouts.admin')

@section('content')
@php($field = '')

<h1>Import from Open Trivia DB</h1>

@if ($errors->any())
    <p class="flash">{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('admin.questions.import.preview') }}" class="row gap">
    @csrf
    <label>Amount
        <input type="number" name="amount" min="1" max="50" required value="{{ old('amount', 10) }}" class="short">
    </label>
    <label>Topic
        <select name="topic">
            <option value="">Any topic</option>
            @foreach ($topics as $id => $name)
                <option value="{{ $id }}" @selected(old('topic') == $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>
    <label>Level
        <select name="difficulty">
            <option value="">Any level</option>
            @foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $value => $name)
                <option value="{{ $value }}" @selected(old('difficulty') === $value)>{{ $name }}</option>
            @endforeach
        </select>
    </label>
    <label>Type
        <select name="type">
            <option value="">Any type</option>
            <option value="multiple" @selected(old('type') === 'multiple')>Multiple choice</option>
            <option value="boolean" @selected(old('type') === 'boolean')>True / False</option>
        </select>
    </label>
    <button type="submit" class="btn">Preview</button>
</form>

@if ($preview)
    <form method="POST" action="{{ route('admin.questions.import') }}" class="gap">
        @csrf
        <label>Save into quiz category
            <select name="category" required>
                <option value="auto">Automatic (by each question’s topic)</option>
                @foreach (\App\Models\Category::groups()['general'] as $slug => $name)
                    @continue($slug === 'general')
                    <option value="{{ $slug }}" @selected(old('category') === $slug)>{{ $name }}</option>
                @endforeach
            </select>
        </label>

        <label class="row gap">
            <input type="checkbox"
                   onchange="this.form.querySelectorAll('input[name=&quot;selected[]&quot;]:not(:disabled)').forEach(box => box.checked = this.checked)">
            Select all
        </label>

        <div class="stack gap">
            @foreach ($preview as $i => $item)
                <label class="item row">
                    <input type="checkbox" name="selected[]" value="{{ $i }}" class="gap" @disabled($item['exists'])>
                    <span>
                        <span class="block">{{ $item['question'] }}</span>
                        <span class="block muted">{{ $item['topic'] ?? '' }}</span>
                        @foreach ($item['options'] as $n => $option)
                            <span class="block {{ $n + 1 === $item['correct_option'] ? 'good' : 'muted' }}">
                                {{ chr(65 + $n) }}. {{ $option }}
                            </span>
                        @endforeach
                        @if ($item['exists'])
                            <span class="block">Already in your questions (or in Deleted questions)</span>
                        @endif
                    </span>
                </label>
            @endforeach
        </div>

        <button type="submit" class="btn">Import selected</button>
    </form>
@endif
@endsection
