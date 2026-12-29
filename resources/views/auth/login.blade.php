@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<div class="card wrap-narrow">
    <h2 style="margin-top:0">Sign in</h2>

    @if($errors->any())
        <div class="flash err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <label class="checkbox">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>

        <button type="submit" class="btn-primary">Sign in</button>
    </form>
</div>
@endsection
