<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buses = Bus::all();

        return view('view.buses', compact('buses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('view.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_bus' => 'required',
            'plat_nomor' => 'required|unique:buses',
            'jumlah_kursi' => 'required',
            'status' => 'required',
        ]);

        Bus::create([
            'nama_bus' => $request->nama_bus,
            'plat_nomor' => $request->plat_nomor,
            'jumlah_kursi' => $request->jumlah_kursi,
            'status' => $request->status,
        ]);

        return redirect('/buses');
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
        $bus = Bus::findOrFail($id);

    return view('view.edit', compact('bus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $request->validate([
        'nama_bus' => 'required',
        'plat_nomor' => 'required',
        'jumlah_kursi' => 'required',
        'status' => 'required',
    ]);

    $bus = Bus::findOrFail($id);

    $bus->update([
        'nama_bus' => $request->nama_bus,
        'plat_nomor' => $request->plat_nomor,
        'jumlah_kursi' => $request->jumlah_kursi,
        'status' => $request->status,
    ]);

    return redirect('/buses');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $bus = Bus::findOrFail($id);

    $bus->delete();

    return redirect('/buses');
    }
}