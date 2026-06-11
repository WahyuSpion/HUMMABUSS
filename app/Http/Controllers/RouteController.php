<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::all();

        return view('view.routes', compact('routes'));
    }

    public function create()
    {
        return view('view.routes_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kota_asal' => 'required',
            'kota_tujuan' => 'required',
            'harga' => 'required',
        ]);

        Route::create([
            'kota_asal' => $request->kota_asal,
            'kota_tujuan' => $request->kota_tujuan,
            'harga' => $request->harga,
        ]);

        return redirect('/routes');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $route = Route::findOrFail($id);

        return view('view.routes_edit', compact('route'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kota_asal' => 'required',
            'kota_tujuan' => 'required',
            'harga' => 'required',
        ]);

        $route = Route::findOrFail($id);

        $route->update([
            'kota_asal' => $request->kota_asal,
            'kota_tujuan' => $request->kota_tujuan,
            'harga' => $request->harga,
        ]);

        return redirect('/routes');
    }

    public function destroy(string $id)
    {
        $route = Route::findOrFail($id);

        $route->delete();

        return redirect('/routes');
    }
}