@extends('layouts.app')
@section('title', 'Accountant Dashboard')

@section('content')
<div class="container-fluid mt-4">
    <h1 class="h2">💰 Accountant Dashboard</h1>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Today's Revenue</h5>
                    <p class="card-text display-6">$3,200</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pending Invoices</h5>
                    <p class="card-text display-6">4</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Monthly Expenses</h5>
                    <p class="card-text display-6">$12,400</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Profit (Month)</h5>
                    <p class="card-text display-6">$8,700</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection