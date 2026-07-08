@extends('layouts.app')
@section('title', 'Add Staff')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-person-plus me-2"></i> Add Staff</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-gold" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Password</label>
                            <input type="password" name="password" class="form-control form-control-gold" placeholder="Min 8 chars" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-gold" placeholder="Confirm password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Role</label>
                            <select name="role" class="form-select form-control-gold" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ old('role')==$role ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Position (Job Title)</label>
                            <input type="text" name="position" class="form-control form-control-gold" value="{{ old('position') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-gold" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Hire Date</label>
                            <input type="date" name="hire_date" class="form-control form-control-gold" value="{{ old('hire_date') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Salary</label>
                            <input type="number" step="0.01" name="salary" class="form-control form-control-gold" placeholder="0.00" value="{{ old('salary') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Address</label>
                            <textarea name="address" class="form-control form-control-gold" rows="2">{{ old('address') }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Staff
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection