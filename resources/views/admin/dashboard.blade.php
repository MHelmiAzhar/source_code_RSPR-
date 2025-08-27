<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    @include('layouts.app')

    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Dashboard
                <small>Admin Control Panel</small>
            </h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title">Welcome to the Admin Dashboard</h3>
                        </div>
                        <div class="box-body">
                            <p>You can manage users, view reports, and handle other administrative tasks from this dashboard.</p>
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