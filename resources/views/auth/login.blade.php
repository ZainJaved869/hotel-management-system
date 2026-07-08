@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: #0a0a0a;">
    <div class="container px-3">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-7 col-lg-5">
                <div class="glass-card rounded-4 p-4 p-sm-5 text-white fade-in-up">
                    <div class="text-center mb-3 mb-sm-4">
                        @if(isset($settings['hotel_logo']) && $settings['hotel_logo'])
                            <img src="{{ asset('storage/'.$settings['hotel_logo']) }}" alt="Logo" class="h-12 mb-2">
                        @else
                            <i class="bi bi-building fs-1 d-block mb-2 gold-text"></i>
                        @endif
                        <h3 class="premium-font fw-bold gold-text">Welcome Back</h3>
                        <p class="text-white-50 small">Sign in to your account</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ url('/login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-white-75"><i class="bi bi-envelope gold-text me-2"></i>Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" placeholder="you@example.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white-75"><i class="bi bi-lock gold-text me-2"></i>Password</label>
                            <input type="password" name="password" class="form-control form-control-gold" placeholder="••••••••" required>
                        </div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" style="background: rgba(212,175,55,0.2); border-color: var(--gold);">
                                <label class="form-check-label text-white-75 small" for="remember"> Remember me</label>
                            </div>
                            <a href="#" class="gold-link small" style="white-space: nowrap;">Forgot password?</a>
                        </div>
                        <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login
                        </button>
                    </form>
                    <div class="text-center mt-3">
                        <p class="text-white-50 small">Don't have an account? <a href="{{ route('signup') }}" class="gold-link">Sign Up</a></p>
                    </div>
                    <!-- Removed the check-in/check-out time section -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection