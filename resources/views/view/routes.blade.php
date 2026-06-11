<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Route - EasyBus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="d-flex justify-content-between mb-3">
            <h2>🛣 Data Route</h2>

            <a href="/routes/create" class="btn btn-primary">
                + Tambah Route
            </a>
        </div>

        <table class="table table-bordered table-hover">

            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Kota Asal</th>
                    <th>Kota Tujuan</th>
                    <th>Harga</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($routes as $route)

                <tr>

                    <td>{{ $route->id }}</td>

                    <td>{{ $route->kota_asal }}</td>

                    <td>{{ $route->kota_tujuan }}</td>

                    <td>Rp {{ number_format($route->harga, 0, ',', '.') }}</td>

                    <td>

                        <a href="{{ route('routes.edit', $route->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('routes.destroy', $route->id) }}"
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
                    <td colspan="5" class="text-center">
                        Belum ada data route
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>