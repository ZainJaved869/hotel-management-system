@extends('layouts.app')
@section('title', 'Manager Dashboard')

@section('content')
<div class="container-fluid mt-4">
    <h1 class="h2">📊 Manager Dashboard</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Occupancy Rate</div>
                <div class="card-body">
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar bg-success" style="width: 78%">78%</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Monthly Revenue</div>
                <div class="card-body">
                    <h3>$28,450</h3>
                    <small class="text-muted">+12% from last month</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection