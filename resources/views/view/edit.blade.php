<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-warning mb-4">
            ✏️ Edit Data Bus
        </h2>

        <form action="{{ route('buses.update', $bus->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Bus</label>
                <input
                    type="text"
                    name="nama_bus"
                    class="form-control"
                    value="{{ $bus->nama_bus }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Plat Nomor</label>
                <input
                    type="text"
                    name="plat_nomor"
                    class="form-control"
                    value="{{ $bus->plat_nomor }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Kursi</label>
                <input
                    type="number"
                    name="jumlah_kursi"
                    class="form-control"
                    value="{{ $bus->jumlah_kursi }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="status" class="form-select">

                    <option value="aktif"
                        {{ $bus->status == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ $bus->status == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="/buses" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>