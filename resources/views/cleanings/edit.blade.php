@extends('layouts.app')
@section('title', 'Edit Cleaning Task')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card rounded-4 p-4 p-sm-5 text-white">
                <h1 class="h2 premium-font gold-text mb-4"><i class="bi bi-pencil-square me-2"></i> Edit Cleaning Task</h1>

                @if($errors->any())
                    <div class="alert alert-danger bg-danger/20 border-0 text-light rounded-3">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cleanings.update', $cleaning) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-75">Room</label>
                            <select name="room_id" class="form-select form-control-gold" required>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}" {{ old('room_id', $cleaning->room_id)==$r->id ? 'selected' : '' }}>
                                        {{ $r->room_number }} ({{ $r->room_type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Assign Staff</label>
                            <select name="staff_id" class="form-select form-control-gold">
                                <option value="">– Unassigned –</option>
                                @foreach($staff as $s)
                                    <option value="{{ $s->id }}" {{ old('staff_id', $cleaning->staff_id)==$s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Cleaning Date</label>
                            <input type="date" name="cleaning_date" class="form-control form-control-gold" 
                                   value="{{ old('cleaning_date', $cleaning->cleaning_date->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white-75">Status</label>
                            <select name="status" class="form-select form-control-gold" required>
                                <option value="pending" {{ old('status', $cleaning->status)=='pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ old('status', $cleaning->status)=='in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $cleaning->status)=='completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white-75">Notes</label>
                            <textarea name="notes" class="form-control form-control-gold" rows="2">{{ old('notes', $cleaning->notes) }}</textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-gold btn-lg w-100 rounded-pill shadow-lg">
                                <i class="bi bi-save me-2"></i> Update Task
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection