<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('General Knowledge Quiz') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body>
    <div class="paper">
    <header class="top">
            <a class="brand" href="{{ route('quiz.home') }}">{{ __('General Knowledge Quiz') }}</a>
            <nav class="lang" aria-label="Language">
                @foreach (['en' => 'English', 'km' => 'ខ្មែរ'] as $code => $label)
                    <a href="{{ route('lang', $code) }}" @if (app()->getLocale() === $code) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>
    </header>
    <main>
        @yield('content')
    </main>
    </div>
</body>
</html>
