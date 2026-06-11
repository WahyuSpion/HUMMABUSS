<!DOCTYPE html>
<html>
<head>
    <title>Tambah Payment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f8fafc;
        }

        .card-custom{
            border:none;
            border-radius:20px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        .page-title{
            color:#2563eb;
            font-weight:bold;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card card-custom">

        <div class="card-body">

            <h2 class="page-title mb-4">
                ➕ Tambah Payment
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

            <form action="/payments" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Booking

                    </label>

                    <select
                        name="booking_id"
                        class="form-control"
                        required>

                        <option value="">
                            -- Pilih Booking --
                        </option>

                        @foreach($bookings as $booking)

                            <option value="{{ $booking->id }}">

                                Booking #{{ $booking->id }}
                                |
                                Tiket: {{ $booking->jumlah_tiket }}
                                |
                                Rp {{ number_format($booking->total_harga,0,',','.') }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Metode Pembayaran

                    </label>

                    <select
                        name="metode_pembayaran"
                        class="form-control"
                        required>

                        <option value="">
                            -- Pilih Metode --
                        </option>

                        <option value="Transfer Bank">
                            Transfer Bank
                        </option>

                        <option value="E-Wallet">
                            E-Wallet
                        </option>

                        <option value="Cash">
                            Cash
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-control"
                        required>

                        <option value="pending">
                            Pending
                        </option>

                        <option value="berhasil">
                            Berhasil
                        </option>

                        <option value="gagal">
                            Gagal
                        </option>

                    </select>

                </div>

                <button
                    type="submit"
                    class="btn btn-success">

                    Simpan

                </button>

                <a href="/payments"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>