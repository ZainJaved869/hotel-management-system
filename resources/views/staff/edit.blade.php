@extends('layouts.app')
@section('title', 'Edit Staff')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Staff</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.update', $staff) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-gold" value="{{ old('name', $staff->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Email</label>
                            <input type="email" name="email" class="form-control form-control-gold" value="{{ old('email', $staff->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Role</label>
                            <select name="role" class="form-select form-control-gold" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" {{ old('role', $staff->role)==$role ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Position</label>
                            <input type="text" name="position" class="form-control form-control-gold" value="{{ old('position', $staff->position) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-gold" value="{{ old('phone', $staff->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Hire Date</label>
                            <input type="date" name="hire_date" class="form-control form-control-gold" value="{{ old('hire_date', $staff->hire_date ? $staff->hire_date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Salary</label>
                            <input type="number" step="0.01" name="salary" class="form-control form-control-gold" value="{{ old('salary', $staff->salary) }}">
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" 
                                    {{ old('is_active', $staff->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label text-white-75" for="is_active">Active</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-white-75">Address</label>
                            <textarea name="address" class="form-control form-control-gold" rows="2">{{ old('address', $staff->address) }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Staff
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection