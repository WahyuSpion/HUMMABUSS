<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>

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
                ✏️ Edit Payment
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

            <form action="/payments/{{ $payment->id }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">

                        Booking

                    </label>

                    <select
                        name="booking_id"
                        class="form-control"
                        required>

                        @foreach($bookings as $booking)

                            <option
                                value="{{ $booking->id }}"
                                {{ $payment->booking_id == $booking->id ? 'selected' : '' }}>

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

                        <option
                            value="Transfer Bank"
                            {{ $payment->metode_pembayaran == 'Transfer Bank' ? 'selected' : '' }}>
                            Transfer Bank
                        </option>

                        <option
                            value="E-Wallet"
                            {{ $payment->metode_pembayaran == 'E-Wallet' ? 'selected' : '' }}>
                            E-Wallet
                        </option>

                        <option
                            value="Cash"
                            {{ $payment->metode_pembayaran == 'Cash' ? 'selected' : '' }}>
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

                        <option
                            value="pending"
                            {{ $payment->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option
                            value="berhasil"
                            {{ $payment->status == 'berhasil' ? 'selected' : '' }}>
                            Berhasil
                        </option>

                        <option
                            value="gagal"
                            {{ $payment->status == 'gagal' ? 'selected' : '' }}>
                            Gagal
                        </option>

                    </select>

                </div>

                <button
                    type="submit"
                    class="btn btn-warning">

                    Update Payment

                </button>

                <a
                    href="/payments"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>