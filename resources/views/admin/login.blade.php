@extends('layouts.admin')

@section('content')
<div>
    <h1>Admin log in</h1>

    <form method="POST" action="{{ route('admin.login') }}" class="stack gap">
        @csrf
        <div>
            <label for="email" class="block">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="gap">
            @error('email') <p class="err">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block">Password</label>
            <input id="password" name="password" type="password" required
                   class="gap">
        </div>
        <label class="row">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button type="submit" class="btn">Log in</button>
    </form>
</div>
@endsection
