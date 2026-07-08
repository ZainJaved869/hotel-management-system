@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-person-circle me-2"></i> My Profile</h1>

                @if(session('success'))
                    <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
                @endif

                @if(session('password_success'))
                    <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('password_success') }}</div>
                @endif

                {{-- Profile Update Form --}}
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-person gold-text me-2"></i>Full Name</label>
                            <input type="text" name="name" class="form-control form-control-gold" value="{{ old('name', $user->name) }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-envelope gold-text me-2"></i>Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" value="{{ old('email', $user->email) }}" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-phone gold-text me-2"></i>Phone</label>
                            <input type="text" name="phone" class="form-control form-control-gold" value="{{ old('phone', $user->phone) }}">
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-person-badge gold-text me-2"></i>Role</label>
                            <input type="text" class="form-control form-control-gold" value="{{ ucfirst($user->role) }}" disabled>
                            <small class="text-white-50">Role cannot be changed here.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-geo-alt gold-text me-2"></i>Address</label>
                            <textarea name="address" class="form-control form-control-gold" rows="2">{{ old('address', $user->address) }}</textarea>
                            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </form>

                <hr style="border-color: rgba(212,175,55,0.3);" class="my-4">

                {{-- Password Update Form --}}
                <h3 class="h5 gold-text"><i class="bi bi-lock me-2"></i>Change Password</h3>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Current Password</label>
                            <input type="password" name="current_password" class="form-control form-control-gold" required>
                            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">New Password</label>
                            <input type="password" name="password" class="form-control form-control-gold" required>
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-gold" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-key me-2"></i> Change Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection