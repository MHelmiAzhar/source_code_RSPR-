@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Prescriptions</h1>
    <a href="{{ route('prescriptions.create') }}" class="btn btn-primary mb-3">Add Prescription</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Doctor Name</th>
                <th>Medication</th>
                <th>Dosage</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescriptions as $prescription)
            <tr>
                <td>{{ $prescription->id }}</td>
                <td>{{ $prescription->patient->name }}</td>
                <td>{{ $prescription->doctor->name }}</td>
                <td>{{ $prescription->medication }}</td>
                <td>{{ $prescription->dosage }}</td>
                <td>
                    <a href="{{ route('prescriptions.edit', $prescription->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('prescriptions.destroy', $prescription->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection