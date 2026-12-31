<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin · Khmer Knowledge Quiz</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<div @auth class="admin" @endauth>
    @auth
    <nav class="side">
        <strong>Quiz admin</strong>
        <a href="{{ route('admin.questions.index') }}" @if (request()->routeIs('admin.questions.*')) aria-current="page" @endif>Questions</a>
        <a href="{{ route('admin.categories.index') }}" @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif>Categories</a>
        <a href="{{ route('admin.settings.edit') }}" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif>Settings</a>
        <a href="{{ route('quiz.home') }}" target="_blank">View site</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="link">Log out</button>
        </form>
    </nav>
    @endauth
    <main class="@auth page @else plain @endauth">
        @if (session('status')) <p class="flash ok">{{ session('status') }}</p> @endif
        @if (session('error')) <p class="flash">{{ session('error') }}</p> @endif
        @yield('content')
    </main>
</div>
</body>
</html>
