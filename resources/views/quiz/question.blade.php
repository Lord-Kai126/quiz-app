@extends('layouts.quiz')

@section('content')
<div :class="left <= 5 && 'low'"
    @keydown.window="if (!$event.repeat && !$event.ctrlKey && !$event.metaKey && !$event.altKey) $refs.form.querySelector(`[data-key='${$event.key.toLowerCase()}']`)?.click()"
    x-data="{
        left: {{ $remaining }},
        total: {{ $limit }},
        submitted: false,
        init() {
            if (this.left <= 0) { this.submitTimeout(); return; }
            const tick = setInterval(() => {
                this.left--;
                if (this.left <= 0) { clearInterval(tick); this.submitTimeout(); }
            }, 1000);
        },
        submitTimeout() {
            if (!this.submitted) { this.submitted = true; this.$refs.form.submit(); }
        }
    }">

    <div class="status">
        <p>
            {{ __('Question :n', ['n' => $number]) }} &middot; {{ __('Score :score / :total', ['score' => $score, 'total' => $answered]) }}
        </p>
        <p class="clock">
            <span x-text="left"></span> {{ __('sec') }}
        </p>
    </div>

    <div class="bar" role="progressbar" aria-label="{{ __('Time left') }}">
        <i
             :style="`width: ${Math.max(0, (left - 1) / total * 100)}%`"></i>
    </div>

    <h1 class="q">{{ $question->question }}</h1>

    <form x-ref="form" method="POST" action="{{ route('quiz.answer') }}" @submit="submitted = true">
        @csrf
        @foreach ($question->options() as $key => $text)
            <button type="submit" name="choice" value="{{ $key }}"
                    class="answer" data-key="{{ strtolower(chr(64 + $key)) }}">
                <b>
                    {{ chr(64 + $key) }}
                </b>
                <span>{{ $text }}</span>
            </button>
        @endforeach
    </form>

    <form method="POST" action="{{ route('quiz.finish') }}" class="actions" @submit="submitted = true">
        @csrf
        <button type="submit" class="link">{{ __('Finish quiz and see score') }}</button>
    </form>
</div>
@endsection
