@extends('layouts.auth')
@section('title', 'Welcome')

@section('content')
<div class="gold-bg min-vh-100 d-flex align-items-center justify-content-center position-relative overflow-hidden">
    <!-- Decorative gold circles -->
    <div class="position-absolute" style="top:5%; left:5%; width:300px; height:300px; background:radial-gradient(circle, rgba(212,175,55,0.1) 0%, transparent 70%); pointer-events:none;"></div>
    <div class="position-absolute" style="bottom:5%; right:5%; width:400px; height:400px; background:radial-gradient(circle, rgba(212,175,55,0.08) 0%, transparent 70%); pointer-events:none;"></div>

    <div class="container text-center text-white fade-in-up">
        <!-- Gold Icon Ring -->
        <div class="gold-icon-ring mx-auto">
            <i class="bi bi-building"></i>
        </div>

        <h1 class="premium-font display-2 fw-bold tracking-tight drop-shadow-lg">
            <span class="gold-text">{{ $settings['hotel_name'] ?? 'Grand Palace' }}</span>
        </h1>
        <p class="lead fs-3 text-white-80 mb-5" style="font-weight:300; letter-spacing:3px; color: rgba(255,255,255,0.7);">
            {{ $settings['tagline'] ?? 'Where Luxury Meets Comfort' }}
        </p>

        <!-- Golden Buttons -->
        <div class="d-flex flex-wrap justify-content-center gap-4">
            <a href="{{ route('login') }}" class="btn btn-gold btn-lg px-5 py-3 rounded-pill shadow-lg">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </a>
            <a href="{{ route('signup') }}" class="btn btn-outline-gold btn-lg px-5 py-3 rounded-pill shadow-lg">
                <i class="bi bi-person-plus me-2"></i> Sign Up
            </a>
        </div>

        <p class="mt-5 text-white-50 small">
            <i class="bi bi-shield-check gold-text me-1"></i> Secure • <i class="bi bi-clock gold-text ms-2 me-1"></i> 24/7 Support
        </p>
    </div>
</div>
@endsection