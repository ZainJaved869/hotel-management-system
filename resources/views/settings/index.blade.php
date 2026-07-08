@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-gear me-2"></i> System Settings</h1>

                @if(session('success'))
                    <div class="alert alert-success bg-success/20 border-0 text-light rounded-3">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        {{-- Hotel Information --}}
                        <div class="col-12"><h5 class="gold-text">Hotel Information</h5></div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Hotel Name</label>
                            <input type="text" name="hotel_name" class="form-control form-control-gold" value="{{ old('hotel_name', $settings['hotel_name'] ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Logo</label>
                            <input type="file" name="logo" class="form-control form-control-gold" accept="image/*">
                            @if(isset($settings['logo']) && $settings['logo'])
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$settings['logo']) }}" alt="Logo" style="max-height:60px;">
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-gold" value="{{ old('phone', $settings['phone'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Address</label>
                            <input type="text" name="address" class="form-control form-control-gold" value="{{ old('address', $settings['address'] ?? '') }}">
                        </div>

                        {{-- Regional & Currency --}}
                        <div class="col-12"><h5 class="gold-text">Regional & Currency</h5></div>
                        <div class="col-md-4">
                            <label class="form-label text-white-75">Currency</label>
                            <input type="text" name="currency" class="form-control form-control-gold" value="{{ old('currency', $settings['currency'] ?? 'USD') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white-75">Timezone</label>
                            <input type="text" name="timezone" class="form-control form-control-gold" value="{{ old('timezone', $settings['timezone'] ?? 'UTC') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white-75">Tax Rate (%)</label>
                            <input type="number" step="0.01" name="tax_rate" class="form-control form-control-gold" value="{{ old('tax_rate', $settings['tax_rate'] ?? 0) }}" required>
                        </div>

                        {{-- Policies --}}
                        <div class="col-12"><h5 class="gold-text">Policies</h5></div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Check‑in Time</label>
                            <input type="text" name="check_in_time" class="form-control form-control-gold" value="{{ old('check_in_time', $settings['check_in_time'] ?? '14:00') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Check‑out Time</label>
                            <input type="text" name="check_out_time" class="form-control form-control-gold" value="{{ old('check_out_time', $settings['check_out_time'] ?? '11:00') }}" required>
                        </div>

                        {{-- Integrations --}}
                        <div class="col-12"><h5 class="gold-text">Integrations</h5></div>
                        <div class="col-md-4">
                            <label class="form-label text-white-75">Email API</label>
                            <input type="text" name="email_api" class="form-control form-control-gold" value="{{ old('email_api', $settings['email_api'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white-75">SMS API</label>
                            <input type="text" name="sms_api" class="form-control form-control-gold" value="{{ old('sms_api', $settings['sms_api'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white-75">Payment Gateway</label>
                            <input type="text" name="payment_gateway" class="form-control form-control-gold" value="{{ old('payment_gateway', $settings['payment_gateway'] ?? '') }}">
                        </div>

                        {{-- Appearance --}}
                        <div class="col-12"><h5 class="gold-text">Appearance</h5></div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Theme</label>
                            <select name="theme" class="form-select form-control-gold">
                                <option value="dark" {{ (old('theme', $settings['theme'] ?? 'dark') == 'dark') ? 'selected' : '' }}>Dark</option>
                                <option value="light" {{ (old('theme', $settings['theme'] ?? 'dark') == 'light') ? 'selected' : '' }}>Light</option>
                            </select>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Save Settings
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection