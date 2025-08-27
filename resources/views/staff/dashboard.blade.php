@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Staff Dashboard</h1>
    <p>Welcome to the staff dashboard. Here you can manage patient registrations and other staff-related tasks.</p>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Patient Registrations
                </div>
                <div class="card-body">
                    <a href="{{ route('registrations.index') }}" class="btn btn-primary">View Registrations</a>
                    <a href="{{ route('patients.create') }}" class="btn btn-success">Add New Patient</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Prescription Management
                </div>
                <div class="card-body">
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-primary">View Prescriptions</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Cashier Functions
                </div>
                <div class="card-body">
                    <a href="{{ route('cashier.index') }}" class="btn btn-primary">Manage Payments</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection