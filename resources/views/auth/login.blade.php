<x-guest-layout>

<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">

<div class="auth-container">

    <h1>Login</h1>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="email" name="email" class="auth-input" placeholder="Email" required>

        <input type="password" name="password" class="auth-input" placeholder="Password" required>

        <button class="auth-button">Login</button>
    </form>

</div>

</x-guest-layout>
