@extends('layouts.auth')
@section('title', 'Sign Up')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: #0a0a0a;">
    <div class="container px-3 py-4">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-8 col-lg-6">
                <div class="glass-card rounded-4 p-4 p-sm-5 text-white fade-in-up">
                    <div class="text-center mb-3">
                        <i class="bi bi-person-plus fs-1 d-block mb-2 gold-text"></i>
                        <h3 class="premium-font fw-bold gold-text">Create Account</h3>
                        <p class="text-white-50 small">Join us and experience luxury</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-white-75"><i class="bi bi-person gold-text me-2"></i>Full Name</label>
                            <input type="text" name="name" class="form-control form-control-gold" placeholder="John Doe" value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white-75"><i class="bi bi-envelope gold-text me-2"></i>Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" placeholder="john@example.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="row g-2">
                            <div class="col-12 col-sm-6 mb-3 mb-sm-0">
                                <label class="form-label text-white-75"><i class="bi bi-lock gold-text me-2"></i>Password</label>
                                <input type="password" name="password" class="form-control form-control-gold" placeholder="Min 8 chars" required>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Confirm</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-gold" placeholder="Confirm" required>
                            </div>
                        </div>

                        {{-- ROLE SELECTION REMOVED – all new users become 'guest' --}}

                        <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg mt-3">
                            <i class="bi bi-person-plus me-2"></i> Create Account
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="text-white-50 small">Already have an account? <a href="{{ route('login') }}" class="gold-link">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection