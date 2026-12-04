<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | User Management</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="auth-card">
        <header>
            <div class="brand"><span class="brand-icon" aria-hidden="true">U</span> User Management</div>
            <h1>@yield('title')</h1>
            <p class="subtitle">@yield('subtitle')</p>
        </header>
        @if (session('error'))
            <div class="alert" role="alert">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>