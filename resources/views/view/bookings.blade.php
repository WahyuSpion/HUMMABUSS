<!DOCTYPE html>

<html>
<head>
    <title>Data Booking</title>

```
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body{
        background:#f3f4f6;
    }

    .card-custom{
        border:none;
        border-radius:20px;
        box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }

    .page-title{
        color:#2563eb;
        font-weight:bold;
    }

    .table thead{
        background:#2563eb;
        color:white;
    }

    .btn-action{
        min-width:80px;
    }
</style>
```

</head>
<body>

<div class="container mt-5">

```
<div class="card card-custom">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h1 class="page-title">
                🎫 Data Booking
            </h1>

            <a href="/bookings/create" class="btn btn-primary">
                + Tambah Booking
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="text-center">
                    <tr>
                        <th>ID</th>
                        <th>Jadwal</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($bookings as $booking)

                    <tr>

                        <td>{{ $booking->id }}</td>

                        <td>

                            <strong>
                                {{ $booking->schedule->bus->nama_bus ?? '-' }}
                            </strong>

                            <br>

                            <small class="text-muted">

                                {{ $booking->schedule->route->kota_asal ?? '-' }}
                                -

                                {{ $booking->schedule->route->kota_tujuan ?? '-' }}

                                |

                                {{ $booking->schedule->tanggal ?? '-' }}

                            </small>

                        </td>

                        <td>
                            {{ $booking->jumlah_tiket }}
                        </td>

                        <td>
                            Rp {{ number_format($booking->total_harga,0,',','.') }}
                        </td>

                        <td>

                            @if($booking->status == 'pending')

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            @elseif($booking->status == 'dibayar')

                                <span class="badge bg-success">
                                    Dibayar
                                </span>

                            @elseif($booking->status == 'dibatalkan')

                                <span class="badge bg-danger">
                                    Dibatalkan
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $booking->status }}
                                </span>

                            @endif

                        </td>

                        <td>

                            <a
                                href="/bookings/{{ $booking->id }}/edit"
                                class="btn btn-warning btn-sm btn-action">

                                Edit

                            </a>

                            <form
                                action="/bookings/{{ $booking->id }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm btn-action"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data booking ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            Belum ada data booking

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
```

</div>

</body>
</html>
