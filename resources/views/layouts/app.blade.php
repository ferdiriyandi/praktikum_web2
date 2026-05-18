<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initil-scale=1.0">
    <meta http-equiv="X-AU-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
        <nav class="navbar navbar-dark bg-primary navbar-expand-lg text-light">
            <div class="container-fluid">
                <a class="nvabar-brand" href="/">Praktikum Web 2</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="nvabar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="nvabarNav">
                @if(Auth::check())
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile') }}">Profile</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
                    </li>

                    <li class="nav-item">
                         <a class="nav-link" href="{{ route('nilai.index') }}">Data Nilai</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <form action="{{ route('auth.logout') }}" method="POST">
                            @csrf 
                            <button type="submit" class="btn btn-danger btn-sm mt-1">logout</button>
                        </form>
                    </li>
                </ul>
                @endif
                </div>
            </div>
        </nav>
        @yield('content')
        <div class="container fixed-bottom">
            <div class="text-center">
                <p>ini footer</p>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integriy="sha384-FKyoEForCGlyvwmx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin=
            anonymous"></script>
</body>
</html>

