@extends('layouts.app')

@section('content')
    <h2 class="text-center">Login</h2>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="text-center">
            <p>Don’t have an account? <a href="{{ route('register') }}">Register</a></p>
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
        
    </form>
@endsection
