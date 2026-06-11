<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<title>Dashboard EasyBus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

    body{
        background:#f4f6f9;
    }

    .card-dashboard{
        border:none;
        border-radius:15px;
        transition:0.3s;
    }

    .card-dashboard:hover{
        transform:translateY(-5px);
    }

    .menu-btn{
        min-width:160px;
    }

</style>
```

</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container-fluid">

        <span class="navbar-brand mb-0 h1">
            🚌 EasyBus Dashboard
        </span>

        <div>

            @guest
                <a href="{{ route('login') }}"
                   class="btn btn-light">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-warning">
                    Register
                </a>
            @endguest

            @auth
                <span class="text-white me-3">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST"
                      action="{{ route('logout') }}"
                      style="display:inline;">
                    @csrf

                    <button type="submit"
                            class="btn btn-danger">
                        Logout
                    </button>
                </form>
            @endauth

        </div>

    </div>
</nav>

<div class="container mt-4">

```
<h2 class="mb-4 text-primary">
    📊 Dashboard Statistik
</h2>

<div class="row">

    <div class="col-md-4 mb-3">
        <div class="card card-dashboard shadow bg-primary text-white">
            <div class="card-body text-center">
                <h5>Total Bus</h5>
                <h1>{{ $totalBus }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card card-dashboard shadow bg-success text-white">
            <div class="card-body text-center">
                <h5>Total Route</h5>
                <h1>{{ $totalRoute }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card card-dashboard shadow bg-warning text-dark">
            <div class="card-body text-center">
                <h5>Total Schedule</h5>
                <h1>{{ $totalSchedule }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card card-dashboard shadow bg-danger text-white">
            <div class="card-body text-center">
                <h5>Total Booking</h5>
                <h1>{{ $totalBooking }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card card-dashboard shadow bg-info text-white">
            <div class="card-body text-center">
                <h5>Total Payment</h5>
                <h1>{{ $totalPayment }}</h1>
            </div>
        </div>
    </div>

</div>

<div class="card shadow border-0 mt-4">

    <div class="card-header bg-white">
        <h4>📈 Grafik Data Sistem</h4>
    </div>

    <div class="card-body">

        <canvas id="dashboardChart"></canvas>

    </div>

</div>

<div class="card shadow border-0 mt-4">

    <div class="card-header bg-white">
        <h4>⚡ Menu Cepat</h4>
    </div>

    <div class="card-body">

        <a href="/buses" class="btn btn-primary menu-btn m-1">
            Data Bus
        </a>

        <a href="/routes" class="btn btn-success menu-btn m-1">
            Data Route
        </a>

        <a href="/schedules" class="btn btn-warning menu-btn m-1">
            Data Schedule
        </a>

        <a href="/bookings" class="btn btn-danger menu-btn m-1">
            Data Booking
        </a>

        <a href="/payments" class="btn btn-info menu-btn m-1">
            Data Payment
        </a>

    </div>

</div>
```

</div>

<script>

const ctx = document.getElementById('dashboardChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Bus',
            'Route',
            'Schedule',
            'Booking',
            'Payment'
        ],

        datasets: [{

            label: 'Jumlah Data',

            data: [
                {{ $totalBus }},
                {{ $totalRoute }},
                {{ $totalSchedule }},
                {{ $totalBooking }},
                {{ $totalPayment }}
            ]

        }]
    }

});

</script>

</body>
</html>
