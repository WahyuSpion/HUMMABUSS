<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Route</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2>Edit Route</h2>

        <form action="{{ route('routes.update', $route->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kota Asal</label>
                <input type="text"
                       name="kota_asal"
                       value="{{ $route->kota_asal }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Kota Tujuan</label>
                <input type="text"
                       name="kota_tujuan"
                       value="{{ $route->kota_tujuan }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number"
                       name="harga"
                       value="{{ $route->harga }}"
                       class="form-control">
            </div>

            <button class="btn btn-primary">
                Update
            </button>

            <a href="/routes" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>