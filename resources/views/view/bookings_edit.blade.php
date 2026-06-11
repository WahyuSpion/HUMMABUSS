<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark">
            <h3 class="mb-0">
                ✏️ Edit Booking
            </h3>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/bookings/{{ $booking->id }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Jadwal
                    </label>

                    <select name="schedule_id" class="form-select">

                        @foreach ($schedules as $schedule)

                            <option
                                value="{{ $schedule->id }}"
                                {{ $booking->schedule_id == $schedule->id ? 'selected' : '' }}
                            >
                                Jadwal {{ $schedule->id }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Jumlah Tiket
                    </label>

                    <input
                        type="number"
                        name="jumlah_tiket"
                        class="form-control"
                        value="{{ $booking->jumlah_tiket }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Total Harga
                    </label>

                    <input
                        type="number"
                        name="total_harga"
                        class="form-control"
                        value="{{ $booking->total_harga }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="pending"
                            {{ $booking->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="dibayar"
                            {{ $booking->status == 'dibayar' ? 'selected' : '' }}>
                            Dibayar
                        </option>

                        <option value="dibatalkan"
                            {{ $booking->status == 'dibatalkan' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>

                    </select>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="/bookings" class="btn btn-secondary">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-warning">
                        Update Booking
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>