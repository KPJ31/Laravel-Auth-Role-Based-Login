@extends('layouts.app')

@section('content')
    <h2 class="text-center mb-4">Register</h2>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        @include('admin.users.fields')
        <div class="text-center">
            <button type="submit" class="btn btn-success">Create Account</button>
            <p class="mt-3 mb-0">Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </form>
@endsection