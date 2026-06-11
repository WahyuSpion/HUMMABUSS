<!DOCTYPE html>
<html>
<head>
    <title>Tambah Booking</title>

    <style>

        body{
            font-family:Arial;
            background:#f5f5f5;
            padding:30px;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
            width:600px;
            margin:auto;
        }

        input, select{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
        }

        button{
            background:#2563eb;
            color:white;
            border:none;
            padding:10px 20px;
            cursor:pointer;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Tambah Booking</h1>

    <form action="/bookings" method="POST">

        @csrf

        <label>Jadwal</label>

        <select name="schedule_id">

            @foreach($schedules as $schedule)

                <option value="{{ $schedule->id }}">

                    Jadwal #{{ $schedule->id }}

                </option>

            @endforeach

        </select>

        <label>Jumlah Tiket</label>

        <input
            type="number"
            name="jumlah_tiket"
            required>

        <label>Total Harga</label>

        <input
            type="number"
            name="total_harga"
            required>

        <button type="submit">

            Simpan Booking

        </button>

    </form>

</div>

</body>
</html>