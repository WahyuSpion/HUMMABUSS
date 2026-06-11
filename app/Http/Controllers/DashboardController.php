<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBus = Bus::count();

        $totalRoute = Route::count();

        $totalSchedule = Schedule::count();

        $totalBooking = Booking::count();

        $totalPayment = Payment::count();

        return view(
            'view.dashboard',
            compact(
                'totalBus',
                'totalRoute',
                'totalSchedule',
                'totalBooking',
                'totalPayment'
            )
        );
    }
}