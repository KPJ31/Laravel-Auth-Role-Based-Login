@extends('layouts.app')

@section('content')
    <h2>Admin Dashboard</h2>
    <p>Welcome, <b>{{ auth()->user()->name }}</b></p>
    <p><b>Email:</b> {{ auth()->user()->email }}</p>
    <p><b>Role:</b> {{ auth()->user()->role }}</p>
    <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
@endsection
