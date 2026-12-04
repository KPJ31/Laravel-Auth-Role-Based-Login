@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Create User</h2>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        @include('admin.users.fields')
        <button type="submit" class="btn btn-success">Create User</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection