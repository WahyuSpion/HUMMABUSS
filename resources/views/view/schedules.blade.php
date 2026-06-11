<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Schedule - EasyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #f8f9fa;
        }

        .card{
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .page-title{
            color: #0d6efd;
            font-weight: bold;
        }

        .table th{
            background-color: #0d6efd;
            color: white;
            text-align: center;
        }

        .table td{
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="card p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">🗓 Data Schedule</h1>

            <a href="/schedules/create" class="btn btn-primary">
                + Tambah Schedule
            </a>
        </div>

        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bus</th>
                    <th>Route</th>
                    <th>Tanggal</th>
                    <th>Jam Berangkat</th>
                    <th>Jam Tiba</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($schedules as $schedule)

                <tr>

                    <td>{{ $schedule->id }}</td>

                    <td>
                        {{ $schedule->bus->nama_bus }}
                    </td>

                    <td>
                        {{ $schedule->route->kota_asal }}
                        →
                        {{ $schedule->route->kota_tujuan }}
                    </td>

                    <td>
                        {{ $schedule->tanggal }}
                    </td>

                    <td>
                        {{ $schedule->jam_berangkat }}
                    </td>

                    <td>
                        {{ $schedule->jam_tiba }}
                    </td>

                    <td>

                        <a href="{{ route('schedules.edit', $schedule->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('schedules.destroy', $schedule->id) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada data schedule
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>