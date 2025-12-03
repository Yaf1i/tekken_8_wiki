<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tekken 8 Wiki')</title>

    @stack('styles')
</head>

<body>

<!-- ===== NAVBAR ===== -->
<header class="navbar">
    <div class="logo">TEKKEN<span class="red">8</span> WIKI</div>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="#">Characters</a>
        <a href="#">Tier List</a>
        <a href="#">Patch Notes</a>

        @auth
            <a href="{{ route('dashboard') }}" class="login-btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="login-btn">Login</a>
        @endauth
    </nav>
</header>

<!-- MAIN CONTENT -->
@yield('content')

<!-- ===== FOOTER ===== -->
<footer>
    © 2025 Tekken 8 Wiki — Fan Made Project
</footer>

</body>
</html>
