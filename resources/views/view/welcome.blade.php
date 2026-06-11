<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            height:100vh;
        }

        .hero{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card-box{
            max-width:600px;
            border:none;
            border-radius:20px;
        }

    </style>

</head>
<body>

<div class="container hero">

    <div class="card shadow-lg card-box">

        <div class="card-body text-center p-5">

            <h1 class="display-4 text-primary">
                🚌 EasyBus
            </h1>

            <p class="lead mt-3">
                Sistem Manajemen Transportasi Bus
            </p>

            <hr>

            <p>
                Kelola Data Bus, Route, Schedule, Booking,
                dan Payment dalam satu dashboard.
            </p>

            @auth

                <a href="{{ route('dashboard') }}"
                   class="btn btn-success btn-lg mt-3">
                    Masuk Dashboard
                </a>

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="mt-3">

                    @csrf

                    <button type="submit"
                            class="btn btn-danger btn-lg">
                        Logout
                    </button>

                </form>

            @else

                <a href="{{ route('login') }}"
                   class="btn btn-primary btn-lg mt-3">
                    Login
                </a>

                @if (Route::has('register'))

                    <a href="{{ route('register') }}"
                       class="btn btn-success btn-lg mt-3">
                        Register
                    </a>

                @endif

            @endauth

        </div>

    </div>

</div>

</body>
</html>