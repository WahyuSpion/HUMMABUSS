<!DOCTYPE html>
<html>
<head>
    <title>Data Payment</title>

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

            <div class="d-flex justify-content-between mb-4">

                <h1 class="page-title">
                    💳 Data Payment
                </h1>

                <a href="/payments/create"
                   class="btn btn-primary">

                    + Tambah Payment

                </a>

            </div>

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>
                        <th>ID</th>
                        <th>Booking</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($payments as $payment)

                    <tr>

                        <td>
                            {{ $payment->id }}
                        </td>

                        <td>
                            Booking #{{ $payment->booking_id }}
                        </td>

                        <td>
                            {{ $payment->metode_pembayaran }}
                        </td>

                        <td>

                            @if($payment->status == 'pending')

                                <span class="badge bg-warning">
                                    Pending
                                </span>

                            @elseif($payment->status == 'berhasil')

                                <span class="badge bg-success">
                                    Berhasil
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Gagal
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="/payments/{{ $payment->id }}/edit"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="/payments/{{ $payment->id }}"
                                method="POST"
                                style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus payment ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            Belum ada data payment

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>