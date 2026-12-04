@extends('layouts.auth')

@section('title', 'Sign in')
@section('subtitle', 'Welcome back. Sign in to your account.')

@section('content')
    @include('auth.google')
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="field">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="username" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <span class="field-error" id="email-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password"  autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <span class="field-error" id="password-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="actions">
            <a href="{{ route('register') }}">Create account</a>
            <button type="submit">Sign in</button>
        </div>
    </form>
@endsection