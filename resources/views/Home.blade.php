@extends('layouts.main')

@section('title', 'Tekken 8 Wiki - Home')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/TK8.css') }}">
@endpush

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <div class="glass-box">
        <h1>Welcome to the Tekken 8 Wiki</h1>
        <p>Your source for movesets, frame data, combos, story, and competitive meta.</p>

        <div class="search-bar">
            <input type="text" placeholder="Search characters, combos, mechanics...">
            <button>🔍</button>
        </div>

        <div class="quick-links">
            <button>🔥 Featured Builds</button>
            <button>🎮 Beginner Guide</button>
            <button>⚡ Frame Data</button>
        </div>
    </div>
</section>

<!-- ===== FEATURED SECTION ===== -->
<section class="featured">
    <h2>🔥 Featured Character</h2>

    <div class="char-card">
        <img src="{{ asset('images/JinKazama.jpeg') }}" alt="Jin Kazama">

        <div>
            <h3>Jin Kazama — Meta Overview</h3>
            <p>Frame data, Rage Art, heat system synergy, punishes, and tournament usage trends.</p>

            <a href="#" class="more-btn">Read More →</a>
        </div>
    </div>
</section>

@endsection
