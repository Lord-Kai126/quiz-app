@extends('layouts.quiz')

@section('content')
    <p class="soft">
        {{ __('Question :n', ['n' => $answered]) }} &middot; {{ __('Score :score / :total', ['score' => $score, 'total' => $answered]) }}
    </p>

    @if ($answer['choice'] === null)
        <p class="verdict bad-text">{{ __("Time's up") }}</p>
    @elseif ($answer['correct'])
        <p class="verdict good-text">{{ __('Correct!') }}</p>
    @else
        <p class="verdict bad-text">{{ __('Not quite') }}</p>
    @endif

    <h1 class="q">{{ $question->question }}</h1>

    <ul>
        @foreach ($question->options() as $key => $text)
            @php
                $isCorrect = $key === $question->correct_option;
                $isChosen = $key === $answer['choice'];
            @endphp
            <li class="answer {{ $isCorrect ? 'good' : ($isChosen ? 'bad' : '') }}">
                <b>
                    {{ chr(64 + $key) }}
                </b>
                <span>{{ $text }}</span>
                @if ($isCorrect)
                    <small>{{ __('Correct answer') }}</small>
                @elseif ($isChosen)
                    <small>{{ __('Your answer') }}</small>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="actions">
        <a href="{{ route('quiz.question') }}" autofocus class="btn">
            {{ __('Next question') }}
        </a>
        <form method="POST" action="{{ route('quiz.finish') }}">
            @csrf
            <button type="submit" class="link">{{ __('Finish and see score') }}</button>
        </form>
    </div>
@endsection
