@extends('layouts.quiz')

@section('content')
    @if ($total === 0)
        <h1>{{ __('No questions answered') }}</h1>
        <p class="soft">{{ __('Start a new quiz and answer at least one question to get a score.') }}</p>
    @else
        <h1>{{ __('You scored :score out of :total', ['score' => $score, 'total' => $total]) }}</h1>
        <p class="soft">{{ __(':percent% correct', ['percent' => round($score / $total * 100)]) }}</p>

        <ul class="review">
            @foreach ($review as $item)
                <li>
                    <p><strong>{{ $item['question'] }}</strong></p>
                    @if ($item['is_correct'])
                        <p class="good-text">{{ __('Correct: :answer', ['answer' => $item['correct']]) }}</p>
                    @else
                        <p class="bad-text">
                            {{ $item['chosen'] ? __('You answered: :answer', ['answer' => $item['chosen']]) : __('Time ran out') }}
                        </p>
                        <p>{{ __('Correct answer: :answer', ['answer' => $item['correct']]) }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('quiz.home') }}"
       class="btn">
        {{ __('Play again') }}
    </a>
@endsection
