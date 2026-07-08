@extends('layouts.app')
@section('title', 'New Cleaning Task')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-brush me-2"></i> New Cleaning Task</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cleanings.store') }}">
                    @csrf
                    <div class="row g-3">
                        {{-- Room --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-door-open gold-text me-2"></i>Room</label>
                            <select name="room_id" class="form-select form-control-gold" required>
                                <option value="">– Select room –</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id')==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Staff --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-person-badge gold-text me-2"></i>Assign Staff</label>
                            <select name="staff_id" class="form-select form-control-gold">
                                <option value="">– Unassigned –</option>
                                @foreach($staff as $s)
                                    <option value="{{ $s->id }}" {{ old('staff_id')==$s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-white-50">Only housekeeping staff are shown.</small>
                        </div>

                        {{-- Cleaning Date --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-calendar gold-text me-2"></i>Cleaning Date</label>
                            <input type="date" name="cleaning_date" class="form-control form-control-gold" 
                                   value="{{ old('cleaning_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label text-white-75"><i class="bi bi-check-circle gold-text me-2"></i>Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status')=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status')=='in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status')=='completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label text-white-75"><i class="bi bi-card-text gold-text me-2"></i>Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Create Task
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection