<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bus - EasyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #f8f9fa;
        }

        .page-title{
            color: #0d6efd;
            font-weight: bold;
        }

        .card{
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .table th{
            background-color: #0d6efd;
            color: white;
            text-align: center;
        }

        .table td{
            vertical-align: middle;
        }

        .badge-active{
            background-color: #198754;
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
        }

        .badge-inactive{
            background-color: #dc3545;
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="card p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">🚌 Data Bus</h1>

            <a href="/buses/create" class="btn btn-primary">
                + Tambah Bus
            </a>
        </div>

        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Bus</th>
                    <th>Plat Nomor</th>
                    <th>Jumlah Kursi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($buses as $bus)

                <tr>
                    <td>{{ $bus->id }}</td>
                    <td>{{ $bus->nama_bus }}</td>
                    <td>{{ $bus->plat_nomor }}</td>
                    <td>{{ $bus->jumlah_kursi }}</td>

                    <td>
                        @if($bus->status == 'aktif')
                            <span class="badge-active">
                                Aktif
                            </span>
                        @else
                            <span class="badge-inactive">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <td>

    <a href="{{ route('buses.edit', $bus->id) }}"
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <form
        action="{{ route('buses.destroy', $bus->id) }}"
        method="POST"
        style="display:inline;"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus data ini?')"
        >
            Hapus
        </button>

    </form>

</td>
                        

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>