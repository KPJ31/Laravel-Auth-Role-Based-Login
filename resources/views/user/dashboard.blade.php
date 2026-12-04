@extends('layouts.app')

@section('content')
    <h2 class="mb-4">My Profile</h2>
    <p><b>Name:</b> {{ auth()->user()->name }}</p>
    <p><b>Email:</b> {{ auth()->user()->email }}</p>
    <p><b>Role:</b> {{ ucfirst(auth()->user()->role) }}</p>
    <p><b>Joined:</b> {{ auth()->user()->created_at->format('d M Y') }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
@endsection