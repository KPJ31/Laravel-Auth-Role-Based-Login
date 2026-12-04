@extends('layouts.auth')

@section('title', 'Create your account')
@section('subtitle', 'A few details and you’re ready to get started.')

@section('content')
    @include('auth.google')
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="field">
            <label for="name">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <span class="field-error" id="name-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="field">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <span class="field-error" id="email-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" minlength="6" autocomplete="new-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            <small class="hint">Use at least 6 characters.</small>
            @error('password')
                <span class="field-error" id="password-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" autocomplete="new-password" required @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror>
            @error('password_confirmation')
                <span class="field-error" id="password_confirmation-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="actions">
            <a href="{{ route('login') }}">Sign in instead</a>
            <button type="submit">Create account</button>
        </div>
    </form>
@endsection