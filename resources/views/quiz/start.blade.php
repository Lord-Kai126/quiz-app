@extends('layouts.quiz')

@section('content')
    <h1>{{ __('Test what you know') }}</h1>
    <p class="soft">
        {{ __('Answer as many questions as you like, with :seconds seconds for each one. You see the correct answer straight after you choose, and you can finish whenever you want.', ['seconds' => $seconds]) }}
    </p>

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('quiz.begin') }}" >
        @csrf
        <h2>{{ __('Choose a category') }}</h2>
        <button type="submit" name="category" value="all" class="btn wide">
                {{ __('All categories') }}
                <small>{{ __(':count questions', ['count' => $total]) }}</small>
        </button>
        <div class="list">
            @foreach ($categories as $slug => $category)
                @if ($slug === 'general' && $topics)
                    <details>
                        <summary class="row">
                            <span>{{ $category['label'] }}</span>
                            <small>{{ __(':count questions', ['count' => $generalTotal]) }}</small>
                        </summary>
                        <div class="sub">
                            @php($choices = ['general-all' => ['label' => __('All General Knowledge'), 'count' => $generalTotal]]
                                + ($category['count'] ? ['general' => ['label' => __('General only'), 'count' => $category['count']]] : [])
                                + $topics)
                            @foreach ($choices as $value => $choice)
                                <button type="submit" name="category" value="{{ $value }}"
                                        class="row">
                                    <span>{{ $choice['label'] }}</span>
                                    <small>{{ __(':count questions', ['count' => $choice['count']]) }}</small>
                                </button>
                            @endforeach
                        </div>
                    </details>
                    @continue
                @endif
                <button type="submit" name="category" value="{{ $slug }}"
                        class="row">
                    <span>{{ $category['label'] }}</span>
                    <small>{{ __(':count questions', ['count' => $category['count']]) }}</small>
                </button>
            @endforeach
        </div>
    </form>
@endsection
