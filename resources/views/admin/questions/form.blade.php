@extends('layouts.admin')

@php
    $editing = $question->exists;
    $input = '';
@endphp

@section('content')
<h1>{{ $editing ? 'Edit question' : 'Add question' }}</h1>

@if ($errors->any())
    <p class="flash">Please fix the errors below.</p>
@endif

<form method="POST" action="{{ $editing ? route('admin.questions.update', $question) : route('admin.questions.store') }}"
      class="narrow gap stack">
    @csrf
    @if ($editing) @method('PUT') @endif

    <div>
        <label for="category" class="block">Category</label>
        <select id="category" name="category">
            @foreach (\App\Models\Category::groups() as $group => $items)
                <optgroup label="{{ $group === 'khmer' ? 'Khmer' : 'General Knowledge' }}">
                    @foreach ($items as $slug => $name)
                        <option value="{{ $slug }}" @selected(old('category', $question->category ?? 'general') === $slug)>{{ $name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('category') <p class="err">{{ $message }}</p> @enderror
    </div>

    <fieldset class="stack gap">
        <legend>English</legend>
        <div>
            <label for="question" class="block">Question</label>
            <textarea id="question" name="question" rows="2" required>{{ old('question', $question->getRawOriginal('question')) }}</textarea>
            @error('question') <p class="err">{{ $message }}</p> @enderror
        </div>
        <p class="muted">Write 4 answers, or only A and B for True / False. Select the correct one.</p>
        @foreach ([1, 2, 3, 4] as $n)
            <div>
                <div class="row">
                    <input type="radio" name="correct_option" value="{{ $n }}" id="correct_{{ $n }}"
                           @checked((int) old('correct_option', $question->correct_option ?? 1) === $n)
                           aria-label="Correct answer {{ chr(64 + $n) }}">
                    <label for="option_{{ $n }}">{{ chr(64 + $n) }}</label>
                    <input id="option_{{ $n }}" name="option_{{ $n }}" @required($n <= 2) value="{{ old('option_'.$n, $question->{'option_'.$n}) }}"
                          >
                </div>
                @error('option_'.$n) <p class="err">{{ $message }}</p> @enderror
            </div>
        @endforeach
        @error('correct_option') <p class="err">{{ $message }}</p> @enderror
    </fieldset>

    <fieldset class="stack gap">
        <legend>Khmer (optional)</legend>
        <p class="muted">Fill in all 5 fields, or leave all empty. Use the same answer order as English.</p>
        <div>
            <label for="question_km" class="block">Question (Khmer)</label>
            <textarea id="question_km" name="question_km" rows="2">{{ old('question_km', $question->question_km) }}</textarea>
            @error('question_km') <p class="err">{{ $message }}</p> @enderror
        </div>
        @foreach ([1, 2, 3, 4] as $n)
            <div>
                <label for="option_{{ $n }}_km" class="block">Answer {{ chr(64 + $n) }} (Khmer)</label>
                <input id="option_{{ $n }}_km" name="option_{{ $n }}_km" value="{{ old('option_'.$n.'_km', $question->{'option_'.$n.'_km'}) }}">
                @error('option_'.$n.'_km') <p class="err">{{ $message }}</p> @enderror
            </div>
        @endforeach
    </fieldset>

    <div class="row">
        <button type="submit" class="btn">
            {{ $editing ? 'Save changes' : 'Add question' }}
        </button>
        <a href="{{ route('admin.questions.index') }}" class="muted">Cancel</a>
    </div>
</form>
@endsection
