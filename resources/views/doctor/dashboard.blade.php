<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    @include('layouts.app')

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Doctor Dashboard</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Welcome, Dr. {{ Auth::user()->name }}</h3>
                            </div>
                            <div class="card-body">
                                <p>Here you can manage your patients, view prescriptions, and more.</p>
                                <a href="{{ route('patients.index') }}" class="btn btn-primary">Manage Patients</a>
                                <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">View Prescriptions</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('layouts.footer')

</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>