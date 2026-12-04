@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Edit User</h2>
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('admin.users.fields')
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection