<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with ([
            'schedule.bus',
            'schedule.route',
        ])->get();

        return view('view.bookings', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schedules = Schedule::all();

        return view('view.bookings_create', compact('schedules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'schedule_id' => 'required',
        'jumlah_tiket' => 'required|numeric',
        'total_harga' => 'required|numeric',
    ]);

    Booking::create([
        'user_id' => Auth::id(),
        'schedule_id' => $request->schedule_id,
        'jumlah_tiket' => $request->jumlah_tiket,
        'total_harga' => $request->total_harga,
        'status' => 'pending',
    ]);

    return redirect('/bookings');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $booking = Booking::findOrFail($id);

        $schedules = Schedule::all();

        return view(
            'view.bookings_edit',
            compact('booking', 'schedules')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'schedule_id' => 'required',
            'jumlah_tiket' => 'required|numeric',
        ]);

           $schedule = Schedule::findOrFail(
        $request->schedule_id
    );

        $booking = Booking::findOrFail($id);

        $booking->update([
            'schedule_id' => $request->schedule_id,
            'jumlah_tiket' => $request->jumlah_tiket,
            'total_harga' => $schedule->harga * $request->jumlah_tiket,
            'status' => $request->status,
        ]);

        return redirect('/bookings');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->delete();

        return redirect('/bookings');
    }
}