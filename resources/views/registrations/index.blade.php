@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Registrations</h1>
    <a href="{{ route('registrations.create') }}" class="btn btn-primary mb-3">Add New Registration</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $registration)
                <tr>
                    <td>{{ $registration->id }}</td>
                    <td>{{ $registration->patient->name }}</td>
                    <td>{{ $registration->doctor->name }}</td>
                    <td>{{ $registration->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('registrations.edit', $registration->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('registrations.destroy', $registration->id) }}" method="POST" style="display:inline;">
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