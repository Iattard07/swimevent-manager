<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SwimEvent Manager</title>
    <link rel="icon" href="{{ asset('images/waves.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="bg-white border-bottom">
        <nav class="container d-flex align-items-center flex-wrap justify-content-between" aria-label="Main">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/waves.svg') }}" width="36" height="36" alt="">
                SwimEvent Manager
            </a>
            <div class="menu">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('swimmers.index') }}" @if(request()->routeIs('swimmers.*')) aria-current="page" @endif>Swimmers</a>
                <a href="{{ route('events.index') }}" @if(request()->routeIs('events.*')) aria-current="page" @endif>Events</a>
                <a href="{{ route('registrations.index') }}" @if(request()->routeIs('registrations.*')) aria-current="page" @endif>Registrations</a>
            </div>
        </nav>
    </header>
    <main class="container py-4">
        @include('partials.alerts')
        @yield('content')
    </main>
</body>
</html>
