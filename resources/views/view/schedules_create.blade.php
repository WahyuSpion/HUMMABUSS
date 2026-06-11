<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Schedule</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4 text-primary">
            ➕ Tambah Schedule
        </h2>

        <form action="{{ route('schedules.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Bus</label>

                <select name="bus_id" class="form-control" required>

                    <option value="">
                        -- Pilih Bus --
                    </option>

                    @foreach($buses as $bus)

                    <option value="{{ $bus->id }}">
                        {{ $bus->nama_bus }}
                    </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Route</label>

                <select name="route_id" class="form-control" required>

                    <option value="">
                        -- Pilih Route --
                    </option>

                    @foreach($routes as $route)

                    <option value="{{ $route->id }}">
                        {{ $route->kota_asal }}
                        →
                        {{ $route->kota_tujuan }}
                    </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Tanggal
                </label>

                <input
                    type="date"
                    name="tanggal"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Jam Berangkat
                </label>

                <input
                    type="time"
                    name="jam_berangkat"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Jam Tiba
                </label>

                <input
                    type="time"
                    name="jam_tiba"
                    class="form-control"
                    required>
            </div>

            <button type="submit"
                    class="btn btn-success">
                Simpan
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