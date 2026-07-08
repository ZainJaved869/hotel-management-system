@extends('layouts.app')
@section('title', 'Housekeeping Dashboard')

@section('content')
<div class="container-fluid mt-4">
    <h1 class="h2">🧹 Housekeeping Dashboard</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Rooms to Clean</h5>
                    <p class="card-text display-6">7</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Clean Rooms</h5>
                    <p class="card-text display-6">25</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Maintenance Requests</h5>
                    <p class="card-text display-6">2</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection