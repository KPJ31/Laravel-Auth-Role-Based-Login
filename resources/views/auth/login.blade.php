@extends('layouts.app')

@section('content')
    <h2 class="text-center mb-4">Login</h2>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label for="email">Email:</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password">Password:</label>
            <input id="password" type="password" name="password" class="form-control" required>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">Login</button>
            <p class="mt-3 mb-0">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
        </div>
    </form>
@endsection