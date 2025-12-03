@extends('layouts.main')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
@endpush

@section('title', 'Admin Dashboard')

@section('content')

<header class="admin-navbar">
    <div class="logo">ADMIN PANEL</div>

    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.users.index') }}">Manage Users</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
        <a href="/logout">Logout</a>
    </nav>
</header>

<div class="admin-container">

    <h1>Welcome, Admin</h1>
    <p>Kelola seluruh sistem Tekken 8 Wiki</p>

    <div class="admin-grid">

        <div class="admin-card">
            <h2>👥 Manage Users</h2>
            <p>Tambah, edit dan hapus Admin/Editor</p>
            <a href="{{ route('admin.users.index') }}" class="btn-main">Open</a>
        </div>

        <div class="admin-card">
            <h2>📊 System Logs</h2>
            <p>Lihat aktivitas login, perubahan data, dsb.</p>
            <a href="#" class="btn-main">Open</a>
        </div>

        <div class="admin-card">
            <h2>⚙ Settings</h2>
            <p>Konfigurasi Sistem</p>
            <a href="#" class="btn-main">Open</a>
        </div>

    </div>

</div>

@endsection
