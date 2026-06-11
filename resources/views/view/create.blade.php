<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4 text-primary">
            ➕ Tambah Data Bus
        </h2>

        <form action="{{ route('buses.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Bus</label>
                <input
                    type="text"
                    name="nama_bus"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Plat Nomor</label>
                <input
                    type="text"
                    name="plat_nomor"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Kursi</label>
                <input
                    type="number"
                    name="jumlah_kursi"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="status" class="form-select">

                    <option value="aktif">
                        Aktif
                    </option>

                    <option value="nonaktif">
                        Nonaktif
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="/buses" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>