<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Laravel Hospital App</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        @include('layouts.app')

        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid">
                    <h1>Welcome to the Laravel Hospital Application</h1>
                    <p>This application allows you to manage patients, prescriptions, and more.</p>
                </div>
            </section>
        </div>

        @include('layouts.footer')
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>