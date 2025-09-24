@extends('layouts.app')

@section('content')
    <h2>Admin Dashboard</h2>
    <p>Welcome, {{ auth()->user()->name }}</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: {{ auth()->user()->role }}</p>
    <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
@endsection
