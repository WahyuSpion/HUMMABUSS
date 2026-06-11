<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Bus;
use App\Models\Route;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::with(['bus', 'route'])->get();

        return view('view.schedules', compact('schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $buses = Bus::all();
        $routes = Route::all();

        return view('view.schedules_create', compact('buses', 'routes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bus_id' => 'required',
            'route_id' => 'required',
            'tanggal' => 'required',
            'jam_berangkat' => 'required',
            'jam_tiba' => 'required',
        ]);

        Schedule::create([
            'bus_id' => $request->bus_id,
            'route_id' => $request->route_id,
            'tanggal' => $request->tanggal,
            'jam_berangkat' => $request->jam_berangkat,
            'jam_tiba' => $request->jam_tiba,
        ]);

        return redirect('/schedules');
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
        $schedule = Schedule::findOrFail($id);

        $buses = Bus::all();
        $routes = Route::all();

        return view(
            'view.schedules_edit',
            compact('schedule', 'buses', 'routes')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'bus_id' => 'required',
            'route_id' => 'required',
            'tanggal' => 'required',
            'jam_berangkat' => 'required',
            'jam_tiba' => 'required',
        ]);

        $schedule = Schedule::findOrFail($id);

        $schedule->update([
            'bus_id' => $request->bus_id,
            'route_id' => $request->route_id,
            'tanggal' => $request->tanggal,
            'jam_berangkat' => $request->jam_berangkat,
            'jam_tiba' => $request->jam_tiba,
        ]);

        return redirect('/schedules');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = Schedule::findOrFail($id);

        $schedule->delete();

        return redirect('/schedules');
    }
}