<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f8f9fa;
        }

        .card{
            border-radius:15px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .title{
            color:#0d6efd;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="card p-4">

        <h2 class="title mb-4">
            ✏️ Edit Schedule
        </h2>

        @if ($errors->any())
            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>
        @endif

        <form action="{{ route('schedules.update', $schedule->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    Bus
                </label>

                <select name="bus_id" class="form-control">

                    @foreach($buses as $bus)

                        <option value="{{ $bus->id }}"
                            {{ $schedule->bus_id == $bus->id ? 'selected' : '' }}>

                            {{ $bus->nama_bus }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Route
                </label>

                <select name="route_id" class="form-control">

                    @foreach($routes as $route)

                        <option value="{{ $route->id }}"
                            {{ $schedule->route_id == $route->id ? 'selected' : '' }}>

                            {{ $route->kota_asal }}
                            -
                            {{ $route->kota_tujuan }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Tanggal
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $schedule->tanggal }}">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jam Berangkat
                </label>

                <input type="time"
                       name="jam_berangkat"
                       class="form-control"
                       value="{{ $schedule->jam_berangkat }}">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Jam Tiba
                </label>

                <input type="time"
                       name="jam_tiba"
                       class="form-control"
                       value="{{ $schedule->jam_tiba }}">

            </div>

            <button type="submit"
                    class="btn btn-success">

                Update Schedule

            </button>

            <a href="/schedules"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

</body>
</html>